{{-- ── Blue Portfolio Banner with scrolling images inside ── --}}
<section class="wd-portfolio-banner">
    <div class="wd-portfolio-banner-inner">
        <h2 class="wd-portfolio-banner-title">Check Out Our Successful<br>Web App Projects</h2>
        <div class="portfolio-filters wd-portfolio-filters">
            <button class="filter-btn" data-category="saas">SaaS</button>
            <button class="filter-btn" data-category="fintech">Fintech</button>
            <button class="filter-btn" data-category="healthcare">Healthcare</button>
            <button class="filter-btn" data-category="logistics">Logistics</button>
            <button class="filter-btn" data-category="e-commerce">E-commerce</button>
            <button class="filter-btn" data-category="education">Education</button>
            <button class="filter-btn" data-category="real-estate">Real Estate</button>
        </div>
    </div>

    {{-- Row 1: scrolls left --}}
    <div class="wd-scroll-row">
        <div class="wd-scroll-track">
            <div class="wd-scroll-item" data-category="saas"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="fintech"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="healthcare"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="logistics"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="e-commerce"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="education"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="real-estate"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="saas"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="fintech"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
        </div>
    </div>

    {{-- Row 2: scrolls right --}}
    <div class="wd-scroll-row wd-scroll-row--rtl">
        <div class="wd-scroll-track">
            <div class="wd-scroll-item" data-category="healthcare"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="logistics"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="e-commerce"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="education"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="real-estate"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="saas"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="fintech"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="healthcare"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="logistics"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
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

{{-- ── Our Web App Development Process ── --}}
<section class="bm-section">
    <div class="bm-container">

        <h2 class="wd-process-title">Our Web App Development Process</h2>

        <div class="wd-process-row">
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">01</span>
                <h3 class="bm-card-title">Discovery</h3>
                <p class="bm-card-desc">We map out your business workflows, user roles, core features, and technical requirements.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--blue">02</span>
                <h3 class="bm-card-title">Architecture</h3>
                <p class="bm-card-desc">We design the system architecture, database structure, and API endpoints before writing a single line of code.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">03</span>
                <h3 class="bm-card-title">Development</h3>
                <p class="bm-card-desc">We build the app in sprints with regular demos, keeping you involved as features come to life.</p>
            </div>
        </div>

        <div class="wd-process-row wd-process-row--center">
            <div class="bm-card">
                <span class="bm-badge bm-badge--blue">04</span>
                <h3 class="bm-card-title">Testing</h3>
                <p class="bm-card-desc">We run thorough QA testing across devices and user scenarios to ensure everything works perfectly.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">05</span>
                <h3 class="bm-card-title">Deployment</h3>
                <p class="bm-card-desc">We deploy to production, configure monitoring, and provide documentation for a smooth handover.</p>
            </div>
        </div>

    </div>
</section>
