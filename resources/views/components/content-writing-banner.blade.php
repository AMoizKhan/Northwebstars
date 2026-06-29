{{-- ── Blue Portfolio Banner with scrolling images inside ── --}}
<section class="wd-portfolio-banner">
    <div class="wd-portfolio-banner-inner">
        <h2 class="wd-portfolio-banner-title">Check Out Our Successful<br>Content Writing Projects</h2>
        <div class="portfolio-filters wd-portfolio-filters">
            <button class="filter-btn" data-category="technology">Technology</button>
            <button class="filter-btn" data-category="e-commerce">E-commerce</button>
            <button class="filter-btn" data-category="healthcare">Healthcare</button>
            <button class="filter-btn" data-category="finance">Finance</button>
            <button class="filter-btn" data-category="real-estate">Real Estate</button>
            <button class="filter-btn" data-category="education">Education</button>
            <button class="filter-btn" data-category="hospitality">Hospitality</button>
        </div>
    </div>

    {{-- Row 1: scrolls left --}}
    <div class="wd-scroll-row">
        <div class="wd-scroll-track">
            <div class="wd-scroll-item" data-category="technology"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="e-commerce"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="healthcare"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="finance"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="real-estate"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="education"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="hospitality"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="technology"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="e-commerce"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
        </div>
    </div>

    {{-- Row 2: scrolls right --}}
    <div class="wd-scroll-row wd-scroll-row--rtl">
        <div class="wd-scroll-track">
            <div class="wd-scroll-item" data-category="healthcare"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="finance"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="real-estate"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="education"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="hospitality"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="technology"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="e-commerce"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="healthcare"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="finance"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
        </div>
    </div>

</section>

<script>
(function () {
    var section = document.querySelector('.wd-portfolio-banner');
    if (!section) return;
    var buttons = section.querySelectorAll('.filter-btn');
    var items   = section.querySelectorAll('.wd-scroll-item');

    function applyFilter(category) {
        items.forEach(function (item) {
            if (item.dataset.category === category) {
                item.classList.remove('wd-dimmed');
            } else {
                item.classList.add('wd-dimmed');
            }
        });
    }

    // Apply default active category on load
    var defaultBtn = section.querySelector('.filter-btn.active');
    if (defaultBtn) applyFilter(defaultBtn.dataset.category);

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            buttons.forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');
            applyFilter(this.dataset.category);
        });
    });
})();
</script>

{{-- ── Our Content Writing Process ── --}}
<section class="bm-section">
    <div class="bm-container">

        <h2 class="wd-process-title">Our Content Writing Process</h2>

        <div class="wd-process-row">
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">01</span>
                <h3 class="bm-card-title">Brief</h3>
                <p class="bm-card-desc">We gather details about your brand voice, target audience, goals, and content requirements.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--blue">02</span>
                <h3 class="bm-card-title">Research</h3>
                <p class="bm-card-desc">We research your industry, competitors, keywords, and topic angles to craft content that performs.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">03</span>
                <h3 class="bm-card-title">Write</h3>
                <p class="bm-card-desc">We write engaging, original content tailored to your audience and optimised for search engines.</p>
            </div>
        </div>

        <div class="wd-process-row wd-process-row--center">
            <div class="bm-card">
                <span class="bm-badge bm-badge--blue">04</span>
                <h3 class="bm-card-title">Edit & Review</h3>
                <p class="bm-card-desc">We review your feedback and refine the content until it perfectly reflects your brand and goals.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">05</span>
                <h3 class="bm-card-title">Deliver</h3>
                <p class="bm-card-desc">We deliver the final content, formatted and ready to publish across your website or marketing channels.</p>
            </div>
        </div>

    </div>
</section>
