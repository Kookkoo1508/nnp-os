<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta
            name="description"
            content="NNP helps businesses connect SAP, custom applications, mobile workflows, automation, dashboards, and support into one smarter operating system."
        >
        <title>NNP OS | SAP, Web Apps, Mobile Workflow &amp; Business Automation</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="boot-sequence" aria-hidden="true">
            <div class="boot-core">
                <span>NNP OS</span>
                <strong>Initializing business command layer</strong>
                <div class="boot-grid">
                    <i></i>
                    <i></i>
                    <i></i>
                    <i></i>
                    <i></i>
                    <i></i>
                </div>
            </div>
        </div>

        <div class="scroll-progress" aria-hidden="true"></div>
        <div class="cosmos-field" aria-hidden="true">
            <div class="cosmos-sun"></div>
            <div class="black-hole">
                <span></span>
            </div>
            <div class="orbit orbit-one"></div>
            <div class="orbit orbit-two"></div>
            <div class="orbit orbit-three"></div>
            <div class="star-cluster cluster-one"></div>
            <div class="star-cluster cluster-two"></div>
            <div class="space-dust dust-one"></div>
            <div class="space-dust dust-two"></div>
        </div>
        <div class="ambient-field" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <header class="site-header" data-reveal>
            <a class="brand" href="#top" aria-label="NNP OS home">
                <span class="brand-mark">NNP</span>
                <span class="brand-text">OS</span>
            </a>

            <nav class="nav-links" aria-label="Primary navigation">
                <a href="#top">NNP OS</a>
                <a href="#modules">Modules</a>
                <a href="#how">How It Works</a>
                <a href="#stories">Stories</a>
                <a href="#contact">Contact</a>
            </nav>

            <a class="nav-cta" href="#contact">Start a Project</a>
        </header>

        <main id="top">
            <section class="hero section-shell">
                <div class="data-rain" aria-hidden="true">
                    <span style="--x: 8%; --d: 0s;"></span>
                    <span style="--x: 18%; --d: 1.4s;"></span>
                    <span style="--x: 32%; --d: 0.6s;"></span>
                    <span style="--x: 46%; --d: 2.2s;"></span>
                    <span style="--x: 61%; --d: 1s;"></span>
                    <span style="--x: 74%; --d: 2.8s;"></span>
                    <span style="--x: 88%; --d: 0.2s;"></span>
                </div>
                <div class="hero-copy" data-reveal>
                    <p class="eyebrow">NNP OS: business systems, connected</p>
                    <h1>The Operating System Behind Your Business</h1>
                    <p class="hero-subhead">
                        SAP. Web Apps. Mobile Workflows. Automation. Support.
                        All connected into one smarter business system.
                    </p>
                    <p class="hero-note">
                        NNP helps teams turn disconnected tools, manual workflows, and scattered data into one connected business flow.
                    </p>
                    <div class="hero-actions" aria-label="Primary actions">
                        <a class="button button-primary" href="#modules">Explore NNP OS</a>
                        <a class="button button-secondary" href="tel:+66851515335">Start a Project</a>
                    </div>
                    <div class="terminal-strip" aria-label="NNP OS live system status">
                        <span>system:</span>
                        <strong data-terminal-status>INIT SAP_CORE</strong>
                    </div>
                </div>

                <div class="command-panel fx-tilt" aria-label="NNP OS connected system map" data-reveal>
                    <div class="panel-scan" aria-hidden="true"></div>
                    <div class="panel-topline">
                        <span class="status-dot" aria-hidden="true"></span>
                        <span>Business Command Center</span>
                        <span class="panel-pulse">Live flow</span>
                    </div>
                    <div class="hero-metrics" aria-hidden="true">
                        <div>
                            <span>SYNC</span>
                            <strong>SAP Ready</strong>
                        </div>
                        <div>
                            <span>FLOW</span>
                            <strong>Mobile Active</strong>
                        </div>
                        <div>
                            <span>QUEUE</span>
                            <strong>Support Clear</strong>
                        </div>
                    </div>
                    <div class="system-map">
                        <div class="map-orbit" aria-hidden="true"></div>
                        <svg class="flow-lines" viewBox="0 0 520 426" aria-hidden="true">
                            <path pathLength="1" d="M78 80 C180 105 210 155 260 213"></path>
                            <path pathLength="1" d="M260 48 C265 118 266 160 260 213"></path>
                            <path pathLength="1" d="M444 88 C350 108 315 158 260 213"></path>
                            <path pathLength="1" d="M456 218 C360 218 320 218 260 213"></path>
                            <path pathLength="1" d="M412 344 C342 310 308 262 260 213"></path>
                            <path pathLength="1" d="M260 380 C260 312 260 264 260 213"></path>
                            <path pathLength="1" d="M80 340 C168 308 208 260 260 213"></path>
                            <path pathLength="1" d="M58 220 C150 220 205 218 260 213"></path>
                        </svg>
                        <div class="system-core">
                            <i class="core-ring ring-one" aria-hidden="true"></i>
                            <i class="core-ring ring-two" aria-hidden="true"></i>
                            <i class="core-ring ring-three" aria-hidden="true"></i>
                            <span>NNP OS</span>
                            <small>System Layer</small>
                        </div>
                        <div class="system-node node-sap">SAP Core</div>
                        <div class="system-node node-finance">Finance Flow</div>
                        <div class="system-node node-inventory">Inventory</div>
                        <div class="system-node node-web">Web App</div>
                        <div class="system-node node-mobile">Mobile Workflow</div>
                        <div class="system-node node-auto">Automation</div>
                        <div class="system-node node-data">Dashboard</div>
                        <div class="system-node node-support">Support Desk</div>
                    </div>
                    <div class="cockpit-panels" aria-hidden="true">
                        <div>
                            <span>Automation Queue</span>
                            <strong>12 workflows</strong>
                        </div>
                        <div>
                            <span>Dashboard Pulse</span>
                            <strong>KPIs online</strong>
                        </div>
                    </div>
                    <div class="panel-grid" aria-hidden="true">
                        <div>
                            <span>Process sync</span>
                            <strong>Connected</strong>
                        </div>
                        <div>
                            <span>Manual work</span>
                            <strong>Reduced</strong>
                        </div>
                        <div>
                            <span>Data view</span>
                            <strong>Ready</strong>
                        </div>
                    </div>
                </div>
            </section>

            <div class="system-divider section-shell" aria-hidden="true">
                <span></span>
                <strong>// BOOTING BUSINESS OPERATIONS</strong>
                <span></span>
            </div>

            <section class="signal-strip section-shell" aria-label="NNP company signals" data-reveal>
                <div>
                    <span>Since</span>
                    <strong>2013</strong>
                </div>
                <div>
                    <span>Base</span>
                    <strong>BKK Office</strong>
                </div>
                <div>
                    <span>Focus</span>
                    <strong>SAP + Custom Apps</strong>
                </div>
                <div>
                    <span>Support</span>
                    <strong>Dedicated Professionals</strong>
                </div>
            </section>

            <section class="problem section-shell" id="problem">
                <div class="section-heading" data-reveal>
                    <p class="eyebrow">The real problem</p>
                    <h2>Your business is running on too many disconnected tools.</h2>
                </div>
                <div class="problem-layout">
                    <div class="problem-list" data-reveal>
                        <p>SAP here.</p>
                        <p>Excel there.</p>
                        <p>Manual reports everywhere.</p>
                        <p>Mobile teams working outside the system.</p>
                        <p>Support requests lost in chats.</p>
                        <p>Data that arrives too late.</p>
                    </div>
                    <div class="solution-card" data-reveal>
                        <span class="card-kicker">The shift</span>
                        <h3>NNP OS brings everything back into one connected flow.</h3>
                        <p>
                            We connect the system you already run with the tools your team actually needs,
                            then keep the flow clean, visible, and easier to operate.
                        </p>
                    </div>
                </div>
            </section>

            <section class="principles section-shell">
                <div class="section-heading" data-reveal>
                    <p class="eyebrow">How NNP shows up</p>
                    <h2>Creative technology, grounded in delivery.</h2>
                    <p>
                        NNP started its journey in 2013 and works from BKK across SAP, web development,
                        mobile applications, and knowledgebase technical support.
                    </p>
                </div>
                <div class="principle-grid">
                    <article class="principle-card" data-reveal>
                        <span>01</span>
                        <h3>Innovation</h3>
                        <p>Produce sharp, modern solutions without adding unnecessary complexity.</p>
                    </article>
                    <article class="principle-card" data-reveal>
                        <span>02</span>
                        <h3>Flexibility</h3>
                        <p>Adapt technology and management processes as business workflows change.</p>
                    </article>
                    <article class="principle-card" data-reveal>
                        <span>03</span>
                        <h3>Quality</h3>
                        <p>Keep reliability, performance, and maintainability visible from the start.</p>
                    </article>
                    <article class="principle-card" data-reveal>
                        <span>04</span>
                        <h3>Customer Service</h3>
                        <p>Respond through dedicated professionals and keep delivery practical.</p>
                    </article>
                </div>
            </section>

            <section class="os-stack section-shell" aria-labelledby="stack-title">
                <div class="section-heading" data-reveal>
                    <p class="eyebrow">NNP OS stack</p>
                    <h2 id="stack-title">One system layer for the way work actually moves.</h2>
                    <p>
                        Think of NNP OS as the connective tissue between business process, SAP,
                        custom interfaces, automation, dashboards, and support.
                    </p>
                </div>
                <div class="stack-stage fx-tilt" data-reveal>
                    <div class="stack-layer layer-top">
                        <span>Business Process</span>
                        <strong>Sales, finance, inventory, operations, field work</strong>
                    </div>
                    <div class="stack-layer">
                        <span>SAP Core</span>
                        <strong>ERP logic, master data, transactions, controls</strong>
                    </div>
                    <div class="stack-layer">
                        <span>Web + Mobile Layer</span>
                        <strong>Apps, portals, approvals, field workflows</strong>
                    </div>
                    <div class="stack-layer">
                        <span>Automation Engine</span>
                        <strong>Reports, alerts, repetitive tasks, integrations</strong>
                    </div>
                    <div class="stack-layer layer-bottom">
                        <span>Data + Support</span>
                        <strong>Dashboards, KPIs, tickets, improvement loop</strong>
                    </div>
                </div>
            </section>

            <div class="system-divider section-shell" aria-hidden="true">
                <span></span>
                <strong>// CORE MODULES ONLINE</strong>
                <span></span>
            </div>

            <section class="modules section-shell" id="modules">
                <div class="section-heading" data-reveal>
                    <p class="eyebrow">System capabilities</p>
                    <h2>Core Modules</h2>
                </div>
                <div class="module-grid">
                    <article class="module-card" data-reveal>
                        <span class="module-index">01</span>
                        <h3>SAP Core</h3>
                        <p>Consulting, implementation, customization, and support for SAP-driven operations across varied industries.</p>
                        <ul>
                            <li>Implementation</li>
                            <li>Customization</li>
                            <li>Support</li>
                        </ul>
                    </article>
                    <article class="module-card" data-reveal>
                        <span class="module-index">02</span>
                        <h3>Web Layer</h3>
                        <p>Custom web applications and portals that fit your team's real workflow and user experience.</p>
                        <ul>
                            <li>Portals</li>
                            <li>Internal tools</li>
                            <li>UX flows</li>
                        </ul>
                    </article>
                    <article class="module-card" data-reveal>
                        <span class="module-index">03</span>
                        <h3>Mobile Flow</h3>
                        <p>Native, cross-platform, and responsive tools for teams that work outside the office.</p>
                        <ul>
                            <li>Field capture</li>
                            <li>Approvals</li>
                            <li>Cloud sync</li>
                        </ul>
                    </article>
                    <article class="module-card" data-reveal>
                        <span class="module-index">04</span>
                        <h3>Automation Engine</h3>
                        <p>Reduce repetitive tasks, manual reports, and disconnected processes.</p>
                        <ul>
                            <li>Alerts</li>
                            <li>Reports</li>
                            <li>Process bots</li>
                        </ul>
                    </article>
                    <article class="module-card" data-reveal>
                        <span class="module-index">05</span>
                        <h3>Data &amp; Dashboard</h3>
                        <p>Turn business data into dashboards, KPIs, and decision-ready insights.</p>
                        <ul>
                            <li>KPI views</li>
                            <li>Data cleanup</li>
                            <li>Decision panels</li>
                        </ul>
                    </article>
                    <article class="module-card" data-reveal>
                        <span class="module-index">06</span>
                        <h3>Support Desk</h3>
                        <p>Knowledgeable application support to keep business systems running smoothly.</p>
                        <ul>
                            <li>Triage</li>
                            <li>Fixes</li>
                            <li>Continuous care</li>
                        </ul>
                    </article>
                </div>
            </section>

            <section class="workflow section-shell" id="how">
                <div class="section-heading" data-reveal>
                    <p class="eyebrow">Operating model</p>
                    <h2>How NNP OS Works</h2>
                </div>
                <div class="steps">
                    <article class="step" data-reveal>
                        <span>01</span>
                        <h3>Decode</h3>
                        <p>We understand your current systems, pain points, and business process.</p>
                    </article>
                    <article class="step" data-reveal>
                        <span>02</span>
                        <h3>Connect</h3>
                        <p>We connect SAP, data, workflows, and custom tools.</p>
                    </article>
                    <article class="step" data-reveal>
                        <span>03</span>
                        <h3>Build</h3>
                        <p>We design and develop web, mobile, and automation solutions.</p>
                    </article>
                    <article class="step" data-reveal>
                        <span>04</span>
                        <h3>Operate</h3>
                        <p>We support, improve, and evolve the system with your business.</p>
                    </article>
                </div>
            </section>

            <section class="stories section-shell" id="stories">
                <div class="section-heading" data-reveal>
                    <p class="eyebrow">Example transformation areas</p>
                    <h2>System Stories</h2>
                    <p>
                        NNP's original work context spans IT consulting, manufacturing, agriculture,
                        household products, logistics and distribution, cement, automotive, oil and gas,
                        food, fabric, and farm equipment environments.
                    </p>
                </div>
                <div class="story-grid">
                    <article class="story-card" data-reveal>
                        <h3>Connecting SAP data with a custom dashboard</h3>
                        <p>Turn operational data into a cleaner view for tracking, action, and decisions.</p>
                    </article>
                    <article class="story-card" data-reveal>
                        <h3>Reducing manual reporting for operation teams</h3>
                        <p>Replace repeated spreadsheet work with automated flows and reusable views.</p>
                    </article>
                    <article class="story-card" data-reveal>
                        <h3>Building mobile workflows for field teams</h3>
                        <p>Give teams outside the office a faster way to capture work and sync updates.</p>
                    </article>
                    <article class="story-card" data-reveal>
                        <h3>Cleaning up disconnected business processes</h3>
                        <p>Map the messy parts, connect the right systems, and make the flow easier to run.</p>
                    </article>
                </div>
            </section>

            <section class="partner-system section-shell" id="partners" aria-labelledby="partners-title">
                <div class="section-heading" data-reveal>
                    <p class="eyebrow">From the original NNP network</p>
                    <h2 id="partners-title">Customers and Partners</h2>
                    <p>
                        Logo assets from the existing NNP website, rebuilt as a lightweight operating-system style carousel.
                    </p>
                </div>

                @php
                    $partnerLogos = [
                        ['src' => 'maxvalu.png', 'alt' => 'MaxValu'],
                        ['src' => 'siampiwat.png', 'alt' => 'Siam Piwat'],
                        ['src' => 'naraya.png', 'alt' => 'NaRaYa'],
                        ['src' => 'cj.png', 'alt' => 'CJ'],
                        ['src' => 'techloft.png', 'alt' => 'Tech Loft'],
                        ['src' => 'jim-thompson.png', 'alt' => 'Jim Thompson'],
                        ['src' => 'atos.png', 'alt' => 'Atos'],
                        ['src' => 'betagro.png', 'alt' => 'Betagro'],
                        ['src' => 'enkei.png', 'alt' => 'Enkei'],
                        ['src' => 'fujitsu.png', 'alt' => 'Fujitsu'],
                        ['src' => 'hitachi.png', 'alt' => 'Hitachi'],
                        ['src' => 'ibm.png', 'alt' => 'IBM'],
                        ['src' => 'itone.png', 'alt' => 'IT One'],
                        ['src' => 'toray.png', 'alt' => 'Toray'],
                        ['src' => 'scg-trading.png', 'alt' => 'SCG Trading'],
                        ['src' => 'scg-chemicals.png', 'alt' => 'SCG Chemicals'],
                        ['src' => 'servion.png', 'alt' => 'Servion'],
                        ['src' => 'hp.png', 'alt' => 'HP'],
                    ];
                @endphp

                <div class="logo-bubble-field" data-reveal>
                    @foreach ($partnerLogos as $index => $logo)
                        <div class="logo-bubble" style="--i: {{ $index }};">
                            <img
                                src="{{ asset('images/partners/transparent/'.$logo['src']) }}"
                                alt="{{ $logo['alt'] }} logo"
                                loading="lazy"
                            >
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="final-cta section-shell" id="contact" data-reveal>
                <div class="cta-field" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <div>
                    <p class="eyebrow">Start with the messy part</p>
                    <h2>Have a messy system? Let's clean it up.</h2>
                    <p>
                        Talk to NNP about SAP, workflow, web applications, mobile tools, automation, and support.
                    </p>
                    <p class="contact-note">
                        Call NNP at <a href="tel:+66851515335">+66(0) 851515335</a>.
                    </p>
                </div>
                <a class="button button-primary" href="tel:+66851515335">Talk to NNP</a>
            </section>
        </main>

        <footer class="site-footer">
            <p>NNP OS is the system layer behind modern business operations.</p>
            <a href="#top">Back to top</a>
        </footer>
    </body>
</html>
