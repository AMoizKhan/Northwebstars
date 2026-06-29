{{-- ════════════════════════════════════════════
    SERVICE CLIENT — Journey Strip + Stats + Why Section
═════════════════════════════════════════════ --}}

{{-- ─── Dual-row sliding strip ─── --}}
<section class="journey-strip journey-strip--dual">

    {{-- Row 1: DESIGNING WEBSITES THAT CONVERT — scrolls LEFT --}}
    <div class="journey-track journey-track--left">
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>
        {{-- duplicate for seamless loop --}}
       <span class="journey-item">BUILDING BRANDS THAT GROW</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">BUILDING BRANDS THAT GROW</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">BUILDING BRANDS THAT GROW</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">BUILDING BRANDS THAT GROW</span>
        <span class="journey-dot">✦</span>
    </div>

</section>

{{-- ─── Stats Strip ─── --}}
<section class="sc-stats-section">
    <div class="sc-stats-grid">

        <div class="sc-stat-box">
            <span class="sc-stat-number">
                <span class="stat-count" data-target="9500">0</span><span class="sc-stat-plus">+</span>
            </span>
            <span class="sc-stat-label">Projects Delivered</span>
        </div>

        <div class="sc-stat-box">
            <span class="sc-stat-number">
                <span class="stat-count" data-target="9500">0</span><span class="sc-stat-plus">+</span>
            </span>
            <span class="sc-stat-label">Happy Clients</span>
        </div>

        <div class="sc-stat-box">
            <span class="sc-stat-number">
                <span class="stat-count" data-target="4995">0</span><span class="sc-stat-plus ">+</span>
            </span>
            <span class="sc-stat-label">Industries Served</span>
        </div>

        <div class="sc-stat-box">
            <span class="sc-stat-number">
                <span class="stat-count" data-target="10" data-pad="2">00</span><span class="sc-stat-plus">+</span>
            </span>
            <span class="sc-stat-label">Years Experience</span>
        </div>

    </div>
</section>

{{-- ─── Why Section ─── --}}
<section class="why-section">
    <div class="why-container">

        <h2 class="why-title">The Importance of Professional Web Solutions</h2>

        <div class="why-grid">

            {{-- Card 01 --}}
            <div class="why-card">
                <span class="why-badge why-badge--dark">01</span>
                <h3 class="why-card-title">Professional<br>First Impression</h3>
                <p class="why-card-desc">A modern website helps your brand look reliable, clean, and business ready.</p>
            </div>

            {{-- Card 02 — highlighted --}}
            <div class="why-card">
                <span class="why-badge why-badge--dark">02</span>
                <h3 class="why-card-title">Better<br>User Experience</h3>
                <p class="why-card-desc">Smart layouts make it easy for visitors to understand your services and take action.</p>
            </div>

            {{-- Card 03 --}}
            <div class="why-card">
                <span class="why-badge why-badge--dark">03</span>
                <h3 class="why-card-title">More<br>Leads and Growth</h3>
                <p class="why-card-desc">Conversion-focused design turns visitors into customers &amp; opportunities.</p>
            </div>

        </div>
    </div>
</section>

<script>
(function () {

    function easeOutCubic(t) { return 1 - Math.pow(1 - t, 3); }

    function pad(num, size) {
        let s = String(num);
        while (s.length < size) s = '0' + s;
        return s;
    }

    function animateCounter(el) {
        const target  = parseInt(el.dataset.target, 10);
        const padSize = el.dataset.pad ? parseInt(el.dataset.pad, 10) : 0;
        const duration = 2200;
        const startTs  = performance.now();

        (function tick(now) {
            const progress = Math.min((now - startTs) / duration, 1);
            const current  = Math.round(easeOutCubic(progress) * target);
            el.textContent = padSize ? pad(current, padSize) : current;
            if (progress < 1) {
                requestAnimationFrame(tick);
            } else {
                el.textContent = padSize ? pad(target, padSize) : target;
            }
        })(startTs);
    }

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

    document.querySelectorAll('.sc-stats-section .stat-count').forEach(function (el) {
        observer.observe(el);
    });
})();
</script>
