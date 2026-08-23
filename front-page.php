<?php
/**
 * Front Page Template
 *
 * @package AK_Studio
 */

get_header();
?>
<main id="main" class="site-main" role="main">
    <section class="hero" id="home" aria-labelledby="hero-title">
        <div class="hero-lines" aria-hidden="true"></div>
        <div class="container hero-layout">
            <div class="hero-copy reveal">
                <h1 id="hero-title">WordPress Websites That Perform</h1>
                <div class="hero-tagline">
                    <i aria-hidden="true"></i>
                    <p>Fast. Secure. Scalable. <strong>Built Right.</strong></p>
                </div>
                <a class="text-link" href="#services"><span aria-hidden="true">→</span> Explore More</a>
            </div>
            <aside class="hero-insight reveal" aria-label="Latest insight">
                <p class="mini-label">Latest Insight</p>
                <h2>Why Speed Optimization Matters for Your WordPress Website</h2>
                <a href="#insights" aria-label="Read latest insight"><span>→</span></a>
            </aside>
        </div>
    </section>
    <section class="intro-services" id="services" aria-labelledby="services-title">
        <div class="container services-layout">
            <div class="services-lead reveal">
                <p class="mini-label">What I Do</p>
                <h2 id="services-title">Helping businesses build fast, secure and scalable WordPress websites that drive results.</h2>
                <a class="text-link" href="#contact">View All Services <span aria-hidden="true">→</span></a>
            </div>
            <div class="service-matrix" aria-label="Services">
                <article class="service-item reveal">
                    <span class="service-icon wp" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor" stroke="none">
                            <path d="M12 1.75A10.25 10.25 0 1 0 22.25 12 10.26 10.26 0 0 0 12 1.75Zm0 1.2a9 9 0 0 1 3.6.75h-.13c-.61 0-1.05.53-1.05 1.1 0 .52.3.95.61 1.47.24.42.52.95.52 1.72 0 .53-.2 1.16-.47 2.02l-.62 2.06-2.24-6.66c.37-.02.71-.06.71-.06.34-.04.3-.53-.04-.51 0 0-1 .08-1.65.08-.6 0-1.63-.08-1.63-.08-.33-.02-.37.49-.04.51 0 0 .32.04.65.06l.95 2.6-1.33 4-2.22-6.6c.37-.02.71-.06.71-.06.34-.04.3-.53-.04-.51 0 0-1 .08-1.65.08l-.4-.01A9 9 0 0 1 12 2.95ZM3.5 8.3l3.7 10.13A9 9 0 0 1 3.5 8.3Zm9.3 4.35 2.28 6.24a.8.8 0 0 0 .06.12 9 9 0 0 1-5.3.15Zm7.03-4.6a9 9 0 0 1-2.28 9.06l2.32-6.7c.43-1.08.57-1.94.57-2.71 0-.28-.02-.53-.05-.77.35.64.55 1.36.55 2.13a9 9 0 0 1-1.11 4.34Z" />
                        </svg>
                    </span>
                    <h3>Custom WordPress Development</h3>
                    <p>Tailored websites built to match your goals.</p>
                </article>
                <article class="service-item reveal">
                    <span class="service-icon woo" aria-hidden="true">
                        <svg viewBox="0 0 40 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <path d="M4 3h32a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H14l-5 4 .6-4H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" stroke-linecap="round" stroke-linejoin="round" />
                            <text x="20" y="11.5" font-size="8.4" font-weight="800" font-family="var(--font-body), sans-serif" fill="currentColor" stroke="none" text-anchor="middle" dominant-baseline="middle" letter-spacing="-0.3">woo</text>
                        </svg>
                    </span>
                    <h3>WooCommerce Development</h3>
                    <p>High converting online stores that sell more.</p>
                </article>
                <article class="service-item reveal">
                    <span class="service-icon speed" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3.5 15a9 9 0 1 1 17 0" />
                            <path d="M12 13.5l4-4.2" />
                            <circle cx="12" cy="13.5" r="1.1" fill="currentColor" stroke="none" />
                        </svg>
                    </span>
                    <h3>Speed Optimization</h3>
                    <p>Lightning fast websites for better performance.</p>
                </article>
                <article class="service-item reveal">
                    <span class="service-icon rotate" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M23 4v6h-6M1 20v-6h6" />
                            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15" />
                        </svg>
                    </span>
                    <h3>Website Maintenance</h3>
                    <p>Regular updates, backups and technical support.</p>
                </article>
                <article class="service-item reveal">
                    <span class="service-icon shield" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            <path d="M9 11l2 2 4-4" />
                        </svg>
                    </span>
                    <h3>Security Hardening</h3>
                    <p>Protect your website from threats and attacks.</p>
                </article>
                <article class="service-item reveal">
                    <span class="service-icon cloud" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 10h-.08A7 7 0 0 0 4.75 12.5a4.8 4.8 0 0 0 .25 9.5H18a5 5 0 0 0 0-10z" />
                            <polyline points="12 12 12 18" />
                            <polyline points="9 15 12 12 15 15" />
                        </svg>
                    </span>
                    <h3>Migration &amp; Upgrades</h3>
                    <p>Seamless migration and bug-free upgrades.</p>
                </article>
            </div>
        </div>
        <div class="container stat-strip" aria-label="Portfolio statistics">
            <div class="stat-item reveal"><strong>8+</strong><span>Years Experience</span></div>
            <div class="stat-item reveal"><strong>100+</strong><span>Projects Completed</span></div>
            <div class="stat-item reveal"><strong>60+</strong><span>Happy Clients</span></div>
            <div class="stat-item reveal"><strong>98%</strong><span>Client Satisfaction</span></div>
        </div>
    </section>
    <section class="section" id="about" aria-labelledby="about-title">
        <div class="container split-layout">
            <div class="section-heading reveal">
                <p class="mini-label">About</p>
                <h2 id="about-title">A technical partner for dependable WordPress builds.</h2>
            </div>
            <div class="section-copy reveal">
                <p>I specialize in custom WordPress development, WooCommerce, performance optimization, maintenance, security and technical SEO. The work is clean, practical and designed to be easy for teams to own after launch.</p>
                <p>Because many client projects cannot be shown publicly, this site focuses on process, standards and expertise instead of a traditional portfolio wall.</p>
            </div>
        </div>
    </section>
    <section class="section section-muted" id="expertise" aria-labelledby="expertise-title">
        <div class="container">
            <div class="section-heading reveal">
                <p class="mini-label">Expertise</p>
                <h2 id="expertise-title">Tools and systems I work with every week.</h2>
            </div>
            <ul class="skill-cloud reveal" aria-label="Technology stack">
                <li>WordPress</li>
                <li>WooCommerce</li>
                <li>PHP</li>
                <li>JavaScript</li>
                <li>HTML5</li>
                <li>CSS3</li>
                <li>Elementor</li>
                <li>Bricks</li>
                <li>ACF</li>
                <li>Git</li>
                <li>Cloudflare</li>
                <li>Technical SEO</li>
            </ul>
        </div>
    </section>
    <section class="section" id="process" aria-labelledby="process-title">
        <div class="container">
            <div class="section-heading reveal">
                <p class="mini-label">Process</p>
                <h2 id="process-title">A simple path from first conversation to stable launch.</h2>
            </div>
            <ol class="process-list">
                <li class="reveal"><span>01</span><strong>Discover</strong>
                    <p>Clarify goals, users, content, constraints and technical requirements.</p>
                </li>
                <li class="reveal"><span>02</span><strong>Plan</strong>
                    <p>Define the structure, scope, stack, milestones and delivery priorities.</p>
                </li>
                <li class="reveal"><span>03</span><strong>Develop</strong>
                    <p>Build responsive, accessible templates with clean WordPress-ready code.</p>
                </li>
                <li class="reveal"><span>04</span><strong>Optimize</strong>
                    <p>Improve speed, SEO, security, forms, analytics and Core Web Vitals.</p>
                </li>
                <li class="reveal"><span>05</span><strong>Launch</strong>
                    <p>Deploy carefully, test key flows and support the first production days.</p>
                </li>
            </ol>
        </div>
    </section>
    <section class="section section-muted" id="insights" aria-labelledby="insights-title">
        <div class="container">
            <div class="section-heading reveal">
                <p class="mini-label">Blog</p>
                <h2 id="insights-title">Proof of expertise without exposing private client work.</h2>
                <p class="section-copy reveal">Read my latest insights and guides on WordPress development, performance, and security.</p>
                <a class="text-link" href="blog.html">Visit the Blog <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>
    <section class="contact" id="contact" aria-labelledby="contact-title">
        <div class="container contact-layout">
            <div class="contact-copy reveal">
                <p class="mini-label">Let's Talk</p>
                <h2 id="contact-title">Ready to bring your next idea to life?</h2>
                <p>Whether you're launching a platform, refining an experience, or exploring new digital possibilities, I’d love to hear about it. Send a brief note and I’ll reply with the next best step.</p>
                <p>
                <a href="mailto:hello@ashrafkhan.me?subject=Let%27s%20talk%20about%20a%20project" class="email-link-big">hello@ashrafkhan.me</a>
            </p>
            <p class="contact-hint">Start with a hello, end with a great collaboration.</p>
            </div>
            
            <?php echo do_shortcode('[contact-form-7 id="54fc6ac" title="Contact form"]'); ?>
        </div>
    </section>
</main>
<?php
get_footer();