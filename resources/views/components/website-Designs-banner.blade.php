{{-- ── Blue Portfolio Banner with scrolling images inside ── --}}
<section class="wd-portfolio-banner">
    <div class="wd-portfolio-banner-inner">
        <h2 class="wd-portfolio-banner-title">Check Out Our Successful<br>E-commerce Website Projects</h2>
        <div class="portfolio-filters wd-portfolio-filters">
            <button class="filter-btn" data-category="fitness">Fitness</button>
            <button class="filter-btn" data-category="food">Food</button>
            <button class="filter-btn" data-category="transport">Transport</button>
            <button class="filter-btn" data-category="technology">Technology</button>
            <button class="filter-btn" data-category="real-estate">Real Estate</button>
            <button class="filter-btn" data-category="fintech">Fintech</button>
            <button class="filter-btn" data-category="construction">Construction</button>
        </div>
    </div>

    {{-- Row 1: scrolls left — home1, home2, home3 --}}
    <div class="wd-scroll-row">
        <div class="wd-scroll-track">
            <div class="wd-scroll-item" data-category="fitness"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="food"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="transport"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="technology"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="real-estate"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="fintech"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="construction"><img src="{{ asset('images/home1.png') }}" alt="Project 1" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="fitness"><img src="{{ asset('images/home2.png') }}" alt="Project 2" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="food"><img src="{{ asset('images/home3.png') }}" alt="Project 3" loading="lazy"></div>
        </div>
    </div>

    {{-- Row 2: scrolls right — home4, home5, home6 --}}
    <div class="wd-scroll-row wd-scroll-row--rtl">
        <div class="wd-scroll-track">
            <div class="wd-scroll-item" data-category="transport"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="technology"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="real-estate"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="fintech"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="construction"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="fitness"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="food"><img src="{{ asset('images/home4.png') }}" alt="Project 4" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="transport"><img src="{{ asset('images/home5.png') }}" alt="Project 5" loading="lazy"></div>
            <div class="wd-scroll-item" data-category="technology"><img src="{{ asset('images/home6.png') }}" alt="Project 6" loading="lazy"></div>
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

{{-- ── Our Website Design Process ── --}}
<section class="bm-section">
    <div class="bm-container">

        <h2 class="wd-process-title">Our Website Design Process</h2>

        <div class="wd-process-row">
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">01</span>
                <h3 class="bm-card-title">Discover</h3>
                <p class="bm-card-desc">We understand your business, target audience, brand style, and website goals.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--blue">02</span>
                <h3 class="bm-card-title">Plan</h3>
                <p class="bm-card-desc">We create the page structure, content flow, and user journey for your website.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">03</span>
                <h3 class="bm-card-title">Design</h3>
                <p class="bm-card-desc">We design a modern and attractive layout that matches your brand identity.</p>
            </div>
        </div>

        <div class="wd-process-row wd-process-row--center">
            <div class="bm-card">
                <span class="bm-badge bm-badge--blue">04</span>
                <h3 class="bm-card-title">Review</h3>
                <p class="bm-card-desc">We collect your feedback and refine the design until it feels polished and professional.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">05</span>
                <h3 class="bm-card-title">Finalize</h3>
                <p class="bm-card-desc">We prepare the final website design for development and launch.</p>
            </div>
        </div>

    </div>
</section>
