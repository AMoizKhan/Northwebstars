<section class="stats-section">
    <div class="stats-container">

        {{-- Heading --}}
        <div class="stats-heading">
            <h2 class="stats-title-blue">A Digital Team</h2>
            <h2 class="stats-title-dark">Focused On Real Results</h2>
        </div>

        {{-- 4 Stat Boxes --}}
        <div class="stats-grid">

            <div class="stat-box">
                <span class="stat-number">
                    <span class="stat-count" data-target="9500">0</span><span class="stat-plus">+</span>
                </span>
                <span class="stat-label">Projects Delivered</span>
            </div>

            <div class="stat-box">
                <span class="stat-number">
                    <span class="stat-count" data-target="9500">0</span><span class="stat-plus">+</span>
                </span>
                <span class="stat-label">Happy Clients</span>
            </div>

            <div class="stat-box">
                <span class="stat-number">
                    <span class="stat-count" data-target="4995">0</span><span class="stat-plus">+</span>
                </span>
                <span class="stat-label">Industries Served</span>
            </div>

            <div class="stat-box">
                <span class="stat-number">
                    <span class="stat-count" data-target="10" data-pad="2">00</span><span class="stat-plus">+</span>
                </span>
                <span class="stat-label">Years Experience</span>
            </div>

        </div>
    </div>
</section>

<script>
(function () {
    /* ── Easing: ease-out cubic ── */
    function easeOutCubic(t) {
        return 1 - Math.pow(1 - t, 3);
    }

    /* ── Pad a number to N digits with leading zeros ── */
    function pad(num, size) {
        let s = String(num);
        while (s.length < size) s = '0' + s;
        return s;
    }

    /* ── Animate a single counter element ── */
    function animateCounter(el) {
        const target   = parseInt(el.dataset.target, 10);
        const padSize  = el.dataset.pad ? parseInt(el.dataset.pad, 10) : 0;
        const duration = 2200; // ms
        const startTs  = performance.now();

        function tick(now) {
            const elapsed  = now - startTs;
            const progress = Math.min(elapsed / duration, 1);
            const eased    = easeOutCubic(progress);
            const current  = Math.round(eased * target);

            el.textContent = padSize ? pad(current, padSize) : current;

            if (progress < 1) {
                requestAnimationFrame(tick);
            } else {
                /* Ensure exact final value */
                el.textContent = padSize ? pad(target, padSize) : target;
            }
        }

        requestAnimationFrame(tick);
    }

    /* ── Trigger via Intersection Observer (fires once per counter) ── */
    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                const el = entry.target;
                if (!el.dataset.animated) {
                    el.dataset.animated = '1';
                    animateCounter(el);
                }
                observer.unobserve(el);
            }
        });
    }, { threshold: 0.4 });

    document.querySelectorAll('.stat-count').forEach(function (el) {
        observer.observe(el);
    });
})();
</script>
