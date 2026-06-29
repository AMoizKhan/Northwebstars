<!-- ── How Do We Build Better Websites? ── -->
<section class="hdbw-section">
    <div class="hdbw-container">

        <h2 class="hdbw-heading">How Do We Build Better Websites?</h2>

        <div class="hdbw-grid">

            <div class="hdbw-card">
                <span class="hdbw-badge hdbw-badge--light">01</span>
                <h3 class="hdbw-card-title">Plan</h3>
                <p class="hdbw-card-desc">We understand your business, audience, services, and goals before creating the
                    website structure.</p>
            </div>

            <div class="hdbw-card">
                <span class="hdbw-badge hdbw-badge--light">02</span>
                <h3 class="hdbw-card-title">Design</h3>
                <p class="hdbw-card-desc">We create a clean, modern, and brand focused design that gives your business a
                    strong digital identity.</p>
            </div>

            <div class="hdbw-card">
                <span class="hdbw-badge hdbw-badge--light">03</span>
                <h3 class="hdbw-card-title">Develop</h3>
                <p class="hdbw-card-desc">We build a responsive, secure, and fast website that works uniformly on every
                    screen.</p>
            </div>

        </div>
    </div>
</section>

<!-- ── Company Description + Stats ── -->
<section class="pd-cs-section">
    <div class="pd-cs-container">

        <div class="pd-cs-left">
            <h2 class="pd-cs-heading">We Design, Develop, and Support <span><span class="pd-cs-digital">Digital</span> Growth</span></h2>
            <p class="pd-cs-desc">NorthStar Web Labs helps businesses build professional websites, online stores, and
                brand identities that create trust and improve online performance.</p>
        </div>

        <div class="pd-cs-right">
            <div class="pd-cs-grid">

                <div class="pd-cs-stat">
                    <span class="pd-cs-stat-number">
                        <span class="pd-cs-count" data-target="9500">0</span><span class="pd-cs-plus">+</span>
                    </span>
                    <span class="pd-cs-stat-label">Projects Delivered</span>
                </div>

                <div class="pd-cs-stat">
                    <span class="pd-cs-stat-number">
                        <span class="pd-cs-count" data-target="9500">0</span><span class="pd-cs-plus">+</span>
                    </span>
                    <span class="pd-cs-stat-label">Happy Clients</span>
                </div>

                <div class="pd-cs-stat">
                    <span class="pd-cs-stat-number">
                        <span class="pd-cs-count" data-target="4995">0</span><span class="pd-cs-plus">+</span>
                    </span>
                    <span class="pd-cs-stat-label">Industries Served</span>
                </div>

                <div class="pd-cs-stat">
                    <span class="pd-cs-stat-number">
                        <span class="pd-cs-count" data-target="10" data-pad="2">00</span><span class="pd-cs-plus">+</span>
                    </span>
                    <span class="pd-cs-stat-label">Years Experience</span>
                </div>

            </div>
        </div>

    </div>
</section>

<script>
    (function() {
        function easeOutCubic(t) {
            return 1 - Math.pow(1 - t, 3);
        }

        function pad(num, size) {
            let s = String(num);
            while (s.length < size) s = '0' + s;
            return s;
        }

        function animateCounter(el) {
            const target = parseInt(el.dataset.target, 10);
            const padSize = el.dataset.pad ? parseInt(el.dataset.pad, 10) : 0;
            const duration = 2200;
            const startTs = performance.now();

            function tick(now) {
                const elapsed = now - startTs;
                const progress = Math.min(elapsed / duration, 1);
                const current = Math.round(easeOutCubic(progress) * target);
                el.textContent = padSize ? pad(current, padSize) : current;
                if (progress < 1) requestAnimationFrame(tick);
                else el.textContent = padSize ? pad(target, padSize) : target;
            }
            requestAnimationFrame(tick);
        }
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    if (!el.dataset.animated) {
                        el.dataset.animated = '1';
                        animateCounter(el);
                    }
                    observer.unobserve(el);
                }
            });
        }, {
            threshold: 0.4
        });
        document.querySelectorAll('.pd-cs-count').forEach(function(el) {
            observer.observe(el);
        });
    })();
</script>
