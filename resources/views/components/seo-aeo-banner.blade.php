{{-- ── Blue Portfolio Banner with scrolling images inside ── --}}
<section class="wd-portfolio-banner">
    <div class="wd-portfolio-banner-inner">
        <h2 class="wd-portfolio-banner-title">Check Out Our Successful<br>SEO & AEO Results</h2>
        <div class="portfolio-filters wd-portfolio-filters">
            <button class="filter-btn" data-category="e-commerce">E-commerce</button>
            <button class="filter-btn" data-category="local-business">Local Business</button>
            <button class="filter-btn" data-category="saas">SaaS</button>
            <button class="filter-btn" data-category="healthcare">Healthcare</button>
            <button class="filter-btn" data-category="real-estate">Real Estate</button>
            <button class="filter-btn" data-category="legal">Legal</button>
            <button class="filter-btn" data-category="education">Education</button>
        </div>
    </div>

    {{-- Row 1: scrolls left --}}
    <div class="wd-scroll-row">
        <div class="wd-scroll-track">
            <div class="wd-scroll-item" data-category="e-commerce"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="local-business"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="saas"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="healthcare"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="real-estate"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="legal"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="education"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="e-commerce"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="local-business"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
        </div>
    </div>

    {{-- Row 2: scrolls right --}}
    <div class="wd-scroll-row wd-scroll-row--rtl">
        <div class="wd-scroll-track">
            <div class="wd-scroll-item" data-category="saas"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="healthcare"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="real-estate"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="legal"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="education"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="e-commerce"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="local-business"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="saas"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="healthcare"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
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

{{-- ── Our SEO & AEO Process ── --}}
<section class="bm-section">
    <div class="bm-container">

        <h2 class="wd-process-title">Our SEO & AEO Process</h2>

        <div class="wd-process-row">
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">01</span>
                <h3 class="bm-card-title">Audit</h3>
                <p class="bm-card-desc">We audit your website's current SEO health, technical issues, rankings, and competitor landscape.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--blue">02</span>
                <h3 class="bm-card-title">Research</h3>
                <p class="bm-card-desc">We identify your best keyword opportunities, search intent patterns, and AEO content gaps.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">03</span>
                <h3 class="bm-card-title">Optimise</h3>
                <p class="bm-card-desc">We implement on-page, technical, and AEO optimisations across your site to improve visibility.</p>
            </div>
        </div>

        <div class="wd-process-row wd-process-row--center">
            <div class="bm-card">
                <span class="bm-badge bm-badge--blue">04</span>
                <h3 class="bm-card-title">Build</h3>
                <p class="bm-card-desc">We create content and earn links that grow your authority and push your rankings higher each month.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">05</span>
                <h3 class="bm-card-title">Track</h3>
                <p class="bm-card-desc">We monitor your rankings, traffic, and AI search appearances, reporting on progress every month.</p>
            </div>
        </div>

    </div>
</section>
