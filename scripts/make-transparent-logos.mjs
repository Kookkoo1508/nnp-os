import { execFileSync } from 'node:child_process';
import { createReadStream, readFileSync, writeFileSync } from 'node:fs';
import { mkdir, readdir, rm } from 'node:fs/promises';
import { basename, extname, join } from 'node:path';
import { inflateSync, deflateSync } from 'node:zlib';

const sourceDir = 'public/images/partners';
const outputDir = 'public/images/partners/transparent';
const tempDir = '/private/tmp/nnp-logo-transparent';
const pngSignature = Buffer.from([137, 80, 78, 71, 13, 10, 26, 10]);

const crcTable = new Uint32Array(256).map((_, n) => {
    let c = n;
    for (let k = 0; k < 8; k += 1) {
        c = c & 1 ? 0xedb88320 ^ (c >>> 1) : c >>> 1;
    }
    return c >>> 0;
});

function crc32(buffer) {
    let c = 0xffffffff;
    for (const byte of buffer) {
        c = crcTable[(c ^ byte) & 0xff] ^ (c >>> 8);
    }
    return (c ^ 0xffffffff) >>> 0;
}

function chunk(type, data) {
    const typeBuffer = Buffer.from(type);
    const out = Buffer.alloc(12 + data.length);
    out.writeUInt32BE(data.length, 0);
    typeBuffer.copy(out, 4);
    data.copy(out, 8);
    out.writeUInt32BE(crc32(Buffer.concat([typeBuffer, data])), 8 + data.length);
    return out;
}

function paeth(a, b, c) {
    const p = a + b - c;
    const pa = Math.abs(p - a);
    const pb = Math.abs(p - b);
    const pc = Math.abs(p - c);
    if (pa <= pb && pa <= pc) return a;
    if (pb <= pc) return b;
    return c;
}

function parsePng(file) {
    const input = readFileSync(file);
    if (!input.subarray(0, 8).equals(pngSignature)) {
        throw new Error(`${file} is not a PNG`);
    }

    let offset = 8;
    let width = 0;
    let height = 0;
    let colorType = 0;
    const idat = [];

    while (offset < input.length) {
        const length = input.readUInt32BE(offset);
        const type = input.subarray(offset + 4, offset + 8).toString('ascii');
        const data = input.subarray(offset + 8, offset + 8 + length);
        offset += length + 12;

        if (type === 'IHDR') {
            width = data.readUInt32BE(0);
            height = data.readUInt32BE(4);
            const bitDepth = data[8];
            colorType = data[9];
            const interlace = data[12];
            if (bitDepth !== 8 || interlace !== 0 || ![2, 6].includes(colorType)) {
                throw new Error(`${file} uses unsupported PNG format`);
            }
        } else if (type === 'IDAT') {
            idat.push(data);
        } else if (type === 'IEND') {
            break;
        }
    }

    const channels = colorType === 6 ? 4 : 3;
    const stride = width * channels;
    const raw = inflateSync(Buffer.concat(idat));
    const rgba = Buffer.alloc(width * height * 4);
    let rawOffset = 0;
    let prev = Buffer.alloc(stride);

    for (let y = 0; y < height; y += 1) {
        const filter = raw[rawOffset];
        rawOffset += 1;
        const row = Buffer.from(raw.subarray(rawOffset, rawOffset + stride));
        rawOffset += stride;

        for (let x = 0; x < stride; x += 1) {
            const left = x >= channels ? row[x - channels] : 0;
            const up = prev[x] ?? 0;
            const upLeft = x >= channels ? prev[x - channels] : 0;
            if (filter === 1) row[x] = (row[x] + left) & 0xff;
            if (filter === 2) row[x] = (row[x] + up) & 0xff;
            if (filter === 3) row[x] = (row[x] + Math.floor((left + up) / 2)) & 0xff;
            if (filter === 4) row[x] = (row[x] + paeth(left, up, upLeft)) & 0xff;
        }

        for (let x = 0; x < width; x += 1) {
            const src = x * channels;
            const dst = (y * width + x) * 4;
            rgba[dst] = row[src];
            rgba[dst + 1] = row[src + 1];
            rgba[dst + 2] = row[src + 2];
            rgba[dst + 3] = channels === 4 ? row[src + 3] : 255;
        }
        prev = row;
    }

    return { width, height, rgba };
}

function writePng(file, width, height, rgba) {
    const stride = width * 4;
    const raw = Buffer.alloc((stride + 1) * height);
    for (let y = 0; y < height; y += 1) {
        raw[y * (stride + 1)] = 0;
        rgba.copy(raw, y * (stride + 1) + 1, y * stride, (y + 1) * stride);
    }

    const ihdr = Buffer.alloc(13);
    ihdr.writeUInt32BE(width, 0);
    ihdr.writeUInt32BE(height, 4);
    ihdr[8] = 8;
    ihdr[9] = 6;

    writeFileSync(
        file,
        Buffer.concat([pngSignature, chunk('IHDR', ihdr), chunk('IDAT', deflateSync(raw, { level: 9 })), chunk('IEND', Buffer.alloc(0))]),
    );
}

function distance(a, b) {
    return Math.hypot(a[0] - b[0], a[1] - b[1], a[2] - b[2]);
}

function sampleBackground({ width, height, rgba }) {
    const points = [
        [0, 0],
        [width - 1, 0],
        [0, height - 1],
        [width - 1, height - 1],
        [Math.floor(width / 2), 0],
        [Math.floor(width / 2), height - 1],
    ];

    const samples = points.map(([x, y]) => {
        const i = (y * width + x) * 4;
        return [rgba[i], rgba[i + 1], rgba[i + 2]];
    });

    return [0, 1, 2].map((channel) => Math.round(samples.reduce((sum, rgb) => sum + rgb[channel], 0) / samples.length));
}

function removeFlatBackground(image) {
    const bg = sampleBackground(image);
    const { width, height, rgba } = image;

    for (let i = 0; i < rgba.length; i += 4) {
        const rgb = [rgba[i], rgba[i + 1], rgba[i + 2]];
        const nearCornerBg = distance(rgb, bg);
        const nearWhite = distance(rgb, [255, 255, 255]);
        const closeness = Math.min(nearCornerBg, nearWhite);
        const existingAlpha = rgba[i + 3];

        if (existingAlpha === 0) continue;
        if (closeness < 24) {
            rgba[i + 3] = 0;
        } else if (closeness < 58) {
            rgba[i + 3] = Math.min(existingAlpha, Math.round(((closeness - 24) / 34) * 255));
        }
    }

    return { width, height, rgba };
}

await mkdir(outputDir, { recursive: true });
await mkdir(tempDir, { recursive: true });

const files = (await readdir(sourceDir)).filter((file) => /\.(png|jpe?g)$/i.test(file));
const converted = [];

for (const file of files) {
    const ext = extname(file).toLowerCase();
    const input = join(sourceDir, file);
    const outputName = `${basename(file, ext)}.png`;
    const output = join(outputDir, outputName);
    let pngInput = input;

    if (ext === '.jpg' || ext === '.jpeg') {
        pngInput = join(tempDir, outputName);
        execFileSync('sips', ['-s', 'format', 'png', input, '--out', pngInput], { stdio: 'ignore' });
    }

    try {
        const image = parsePng(pngInput);
        writePng(output, image.width, image.height, removeFlatBackground(image).rgba);
        converted.push(outputName);
    } catch (error) {
        console.warn(`Skipped ${file}: ${error.message}`);
    }
}

await rm(tempDir, { recursive: true, force: true });
console.log(`Converted ${converted.length} logos: ${converted.join(', ')}`);
