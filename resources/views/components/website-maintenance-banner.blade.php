{{-- ── Blue Portfolio Banner with scrolling images inside ── --}}
<section class="wd-portfolio-banner">
    <div class="wd-portfolio-banner-inner">
        <h2 class="wd-portfolio-banner-title">Check Out Our Website<br>Maintenance Work</h2>
        <div class="portfolio-filters wd-portfolio-filters">
            <button class="filter-btn" data-category="wordpress">WordPress</button>
            <button class="filter-btn" data-category="shopify">Shopify</button>
            <button class="filter-btn" data-category="laravel">Laravel</button>
            <button class="filter-btn" data-category="e-commerce">E-commerce</button>
            <button class="filter-btn" data-category="corporate">Corporate</button>
            <button class="filter-btn" data-category="portfolio">Portfolio</button>
            <button class="filter-btn" data-category="saas">SaaS</button>
        </div>
    </div>

    {{-- Row 1: scrolls left --}}
    <div class="wd-scroll-row">
        <div class="wd-scroll-track">
            <div class="wd-scroll-item" data-category="wordpress"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="shopify"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="laravel"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="e-commerce"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="corporate"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="portfolio"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="saas"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="wordpress"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="shopify"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
        </div>
    </div>

    {{-- Row 2: scrolls right --}}
    <div class="wd-scroll-row wd-scroll-row--rtl">
        <div class="wd-scroll-track">
            <div class="wd-scroll-item" data-category="laravel"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="e-commerce"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="corporate"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="portfolio"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="saas"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="wordpress"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="shopify"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="laravel"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="e-commerce"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
        </div>
    </div>

</section>

<script>
(function () {
    var section = document.querySelector('.wd-portfolio-banner');
    if (!section) return;
    var buttons = section.querySelectorAll('.filter-btn');
    var items   = section.querySelectorAll('.wd-scroll-item');
    function applyFilter(cat) {
        items.forEach(function (item) {
            item.classList.toggle('wd-dimmed', item.dataset.category !== cat);
        });
    }
    var def = section.querySelector('.filter-btn.active');
    if (def) applyFilter(def.dataset.category);
    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            buttons.forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');
            applyFilter(this.dataset.category);
        });
    });
})();
</script>

{{-- ── Our Website Maintenance Process ── --}}
<section class="bm-section">
    <div class="bm-container">

        <h2 class="wd-process-title">Our Website Maintenance Process</h2>

        <div class="wd-process-row">
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">01</span>
                <h3 class="bm-card-title">Audit</h3>
                <p class="bm-card-desc">We run a full audit of your website to identify security gaps, outdated plugins, and performance issues.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--blue">02</span>
                <h3 class="bm-card-title">Plan</h3>
                <p class="bm-card-desc">We create a tailored maintenance schedule covering updates, backups, monitoring, and priority fixes.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">03</span>
                <h3 class="bm-card-title">Maintain</h3>
                <p class="bm-card-desc">We apply updates, security patches, content changes, and technical fixes on a regular schedule.</p>
            </div>
        </div>

        <div class="wd-process-row wd-process-row--center">
            <div class="bm-card">
                <span class="bm-badge bm-badge--blue">04</span>
                <h3 class="bm-card-title">Monitor</h3>
                <p class="bm-card-desc">We continuously monitor uptime, performance, and security to catch and resolve issues proactively.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">05</span>
                <h3 class="bm-card-title">Report</h3>
                <p class="bm-card-desc">We send you a clear monthly report summarising all work done, metrics, and recommendations.</p>
            </div>
        </div>

    </div>
</section>
