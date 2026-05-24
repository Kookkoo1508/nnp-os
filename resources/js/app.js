const revealItems = document.querySelectorAll('[data-reveal]');
const canAnimate = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const setLoaded = () => document.body.classList.add('is-loaded');

if (canAnimate) {
    window.addEventListener('load', () => {
        window.setTimeout(setLoaded, 720);
    });
    window.setTimeout(setLoaded, 1800);
} else {
    setLoaded();
}

if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.16 },
    );

    revealItems.forEach((item) => revealObserver.observe(item));
} else {
    revealItems.forEach((item) => item.classList.add('is-visible'));
}

if (canAnimate) {
    const terminalStatus = document.querySelector('[data-terminal-status]');
    const statuses = [
        'INIT SAP_CORE',
        'LINK MOBILE_FLOW',
        'SYNC DASHBOARD',
        'ROUTE AUTOMATION',
        'CLEAR SUPPORT_QUEUE',
        'NNP OS ONLINE',
    ];

    if (terminalStatus) {
        let statusIndex = 0;
        window.setInterval(() => {
            statusIndex = (statusIndex + 1) % statuses.length;
            terminalStatus.textContent = statuses[statusIndex];
        }, 1400);
    }

    const updateScrollProgress = () => {
        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        const progress = scrollable > 0 ? window.scrollY / scrollable : 0;

        document.documentElement.style.setProperty('--scroll-progress', progress.toFixed(4));
    };

    updateScrollProgress();
    window.addEventListener('scroll', updateScrollProgress, { passive: true });

    document.querySelectorAll('.fx-tilt').forEach((panel) => {
        panel.addEventListener('pointermove', (event) => {
            const rect = panel.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width - 0.5;
            const y = (event.clientY - rect.top) / rect.height - 0.5;

            panel.style.setProperty('--tilt-x', (x * 5).toFixed(2));
            panel.style.setProperty('--tilt-y', (y * 5).toFixed(2));
        });

        panel.addEventListener('pointerleave', () => {
            panel.style.setProperty('--tilt-x', '0');
            panel.style.setProperty('--tilt-y', '0');
        });
    });

    document.querySelectorAll('.module-card, .story-card, .principle-card').forEach((card) => {
        card.addEventListener('pointermove', (event) => {
            const rect = card.getBoundingClientRect();
            const x = ((event.clientX - rect.left) / rect.width) * 100;
            const y = ((event.clientY - rect.top) / rect.height) * 100;

            card.style.setProperty('--mx', `${x.toFixed(1)}%`);
            card.style.setProperty('--my', `${y.toFixed(1)}%`);
        });
    });

    const blackHole = document.querySelector('.black-hole');
    const sectionTrack = Array.from(document.querySelectorAll('main > section.section-shell'));
    const warpTargets = Array.from(
        document.querySelectorAll(
            '.solution-card, .module-card, .principle-card, .step, .story-card, .final-cta, .stack-layer',
        ),
    );
    const travelAnchors = [
        { x: 78, y: 18, scale: 0.92 },
        { x: 22, y: 34, scale: 1.06 },
        { x: 74, y: 46, scale: 1.0 },
        { x: 28, y: 58, scale: 1.05 },
        { x: 72, y: 68, scale: 1.0 },
        { x: 30, y: 78, scale: 1.04 },
        { x: 67, y: 84, scale: 1.08 },
        { x: 48, y: 88, scale: 1.1 },
    ];
    const blackHoleState = { x: 78, y: 18, scale: 0.92 };

    const smoothstep = (value) => value * value * (3 - 2 * value);

    const lerp = (start, end, amount) => start + (end - start) * amount;

    const updateBlackHoleTravel = () => {
        if (!blackHole || window.innerWidth < 900 || sectionTrack.length === 0) return;

        const scrollable = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
        const viewProgress = window.scrollY / scrollable;
        const sectionCount = Math.min(sectionTrack.length, travelAnchors.length);
        const scaled = viewProgress * (sectionCount - 1);
        const index = Math.min(sectionCount - 2, Math.max(0, Math.floor(scaled)));
        const local = smoothstep(Math.max(0, Math.min(1, scaled - index)));
        const current = travelAnchors[index];
        const next = travelAnchors[Math.min(index + 1, travelAnchors.length - 1)];

        const sectionRect = sectionTrack[index].getBoundingClientRect();
        const sectionCenter = sectionRect.top + sectionRect.height * 0.45;
        const viewCenter = window.innerHeight * 0.42;
        const verticalBias = Math.max(-8, Math.min(8, (viewCenter - sectionCenter) / window.innerHeight * 16));
        const curve = Math.sin(local * Math.PI) * 6;

        const targetX = lerp(current.x, next.x, local) + curve;
        const targetY = lerp(current.y, next.y, local) + verticalBias;
        const targetScale = lerp(current.scale, next.scale, local) + Math.sin(local * Math.PI) * 0.035;

        blackHoleState.x = lerp(blackHoleState.x, targetX, 0.032);
        blackHoleState.y = lerp(blackHoleState.y, targetY, 0.032);
        blackHoleState.scale = lerp(blackHoleState.scale, targetScale, 0.032);

        blackHole.style.setProperty('--bh-x', blackHoleState.x.toFixed(3));
        blackHole.style.setProperty('--bh-y', blackHoleState.y.toFixed(3));
        blackHole.style.setProperty('--bh-scale', blackHoleState.scale.toFixed(3));
    };

    const updateGravitationalWarp = () => {
        if (!blackHole || window.innerWidth < 900) return;

        updateBlackHoleTravel();
        const holeRect = blackHole.getBoundingClientRect();
        const holeX = holeRect.left + holeRect.width / 2;
        const holeY = holeRect.top + holeRect.height / 2;
        const radius = Math.max(1120, holeRect.width * 2.4);

        warpTargets.forEach((target) => {
            const rect = target.getBoundingClientRect();
            const targetX = rect.left + rect.width / 2;
            const targetY = rect.top + rect.height / 2;
            const dx = holeX - targetX;
            const dy = holeY - targetY;
            const distance = Math.hypot(dx, dy);
            const influence = Math.pow(Math.max(0, 1 - distance / radius), 1.7);

            if (influence <= 0.035) {
                target.classList.remove('is-warping');
                target.style.setProperty('--warp', '0');
                target.style.setProperty('--warp-x', '0');
                target.style.setProperty('--warp-y', '0');
                return;
            }

            target.classList.add('is-warping');
            target.style.setProperty('--warp', influence.toFixed(3));
            target.style.setProperty('--warp-x', (dx / radius).toFixed(3));
            target.style.setProperty('--warp-y', (dy / radius).toFixed(3));
        });

        window.requestAnimationFrame(updateGravitationalWarp);
    };

    if (blackHole && warpTargets.length > 0 && window.innerWidth >= 900) {
        window.requestAnimationFrame(updateGravitationalWarp);
    }
}
