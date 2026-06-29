{{-- ── Blue Portfolio Banner with scrolling images inside ── --}}
<section class="wd-portfolio-banner">
    <div class="wd-portfolio-banner-inner">
        <h2 class="wd-portfolio-banner-title">Check Out Our Successful<br>Logo & Branding Projects</h2>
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

    {{-- Row 1: scrolls left — logo projects (18 × 2 for infinite loop) --}}
    <div class="wd-logo-scroll-row">
        <div class="wd-logo-scroll-track">
            <div class="wd-logo-scroll-item" data-category="fitness"><img src="{{ asset('images/logos/01_Turkista.png') }}" alt="Turkista" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="food"><img src="{{ asset('images/logos/02_Game_Set_Match.png') }}" alt="Game Set Match" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="transport"><img src="{{ asset('images/logos/03_Pikes_Peak_Shroomery.png') }}" alt="Pikes Peak Shroomery" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="technology"><img src="{{ asset('images/logos/04_Sphinx_Crypto.png') }}" alt="Sphinx Crypto" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="real-estate"><img src="{{ asset('images/logos/05_Anirva.png') }}" alt="Anirva" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="fintech"><img src="{{ asset('images/logos/06_Doeksen_Creative.png') }}" alt="Doeksen Creative" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="construction"><img src="{{ asset('images/logos/07_Da_Bar.png') }}" alt="Da Bar" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="fitness"><img src="{{ asset('images/logos/08_BeardsVibe.png') }}" alt="BeardsVibe" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="food"><img src="{{ asset('images/logos/09_Numa_Health_Network.png') }}" alt="Numa Health Network" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="transport"><img src="{{ asset('images/logos/10_Bacara_Wealth.png') }}" alt="Bacara Wealth" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="technology"><img src="{{ asset('images/logos/11_P_Logo.png') }}" alt="P Logo" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="real-estate"><img src="{{ asset('images/logos/12_Cure.png') }}" alt="Cure" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="fintech"><img src="{{ asset('images/logos/13_Mens_Fashion_Store.png') }}" alt="Mens Fashion Store" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="construction"><img src="{{ asset('images/logos/14_Basketball.png') }}" alt="Basketball" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="fitness"><img src="{{ asset('images/logos/15_Honey_Bee.png') }}" alt="Honey Bee" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="food"><img src="{{ asset('images/logos/16_Skin_Life.png') }}" alt="Skin Life" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="transport"><img src="{{ asset('images/logos/17_Adventure.png') }}" alt="Adventure" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="technology"><img src="{{ asset('images/logos/18_Gamer.png') }}" alt="Gamer" loading="lazy"></div>
            {{-- Duplicate set for seamless loop --}}
            <div class="wd-logo-scroll-item" data-category="fitness"><img src="{{ asset('images/logos/01_Turkista.png') }}" alt="Turkista" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="food"><img src="{{ asset('images/logos/02_Game_Set_Match.png') }}" alt="Game Set Match" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="transport"><img src="{{ asset('images/logos/03_Pikes_Peak_Shroomery.png') }}" alt="Pikes Peak Shroomery" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="technology"><img src="{{ asset('images/logos/04_Sphinx_Crypto.png') }}" alt="Sphinx Crypto" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="real-estate"><img src="{{ asset('images/logos/05_Anirva.png') }}" alt="Anirva" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="fintech"><img src="{{ asset('images/logos/06_Doeksen_Creative.png') }}" alt="Doeksen Creative" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="construction"><img src="{{ asset('images/logos/07_Da_Bar.png') }}" alt="Da Bar" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="fitness"><img src="{{ asset('images/logos/08_BeardsVibe.png') }}" alt="BeardsVibe" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="food"><img src="{{ asset('images/logos/09_Numa_Health_Network.png') }}" alt="Numa Health Network" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="transport"><img src="{{ asset('images/logos/10_Bacara_Wealth.png') }}" alt="Bacara Wealth" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="technology"><img src="{{ asset('images/logos/11_P_Logo.png') }}" alt="P Logo" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="real-estate"><img src="{{ asset('images/logos/12_Cure.png') }}" alt="Cure" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="fintech"><img src="{{ asset('images/logos/13_Mens_Fashion_Store.png') }}" alt="Mens Fashion Store" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="construction"><img src="{{ asset('images/logos/14_Basketball.png') }}" alt="Basketball" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="fitness"><img src="{{ asset('images/logos/15_Honey_Bee.png') }}" alt="Honey Bee" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="food"><img src="{{ asset('images/logos/16_Skin_Life.png') }}" alt="Skin Life" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="transport"><img src="{{ asset('images/logos/17_Adventure.png') }}" alt="Adventure" loading="lazy"></div>
            <div class="wd-logo-scroll-item" data-category="technology"><img src="{{ asset('images/logos/18_Gamer.png') }}" alt="Gamer" loading="lazy"></div>
        </div>
    </div>

</section>

<script>
(function () {
    var section = document.querySelector('.wd-portfolio-banner');
    if (!section) return;
    var buttons = section.querySelectorAll('.filter-btn');
    var items   = section.querySelectorAll('.wd-logo-scroll-item');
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

        <h2 class="wd-process-title">Our Logo & Branding Process</h2>

        <div class="wd-process-row">
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">01</span>
                <h3 class="bm-card-title">Discover</h3>
                <p class="bm-card-desc">We learn about your business, competitors, target audience, and the vision
                    behind your brand.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--blue">02</span>
                <h3 class="bm-card-title">Concept</h3>
                <p class="bm-card-desc">We explore multiple logo directions and visual styles that align with your
                    brand personality.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">03</span>
                <h3 class="bm-card-title">Design</h3>
                <p class="bm-card-desc">We craft polished logo concepts with colors, typography, and icon variations
                    for your review.</p>
            </div>
        </div>

        <div class="wd-process-row wd-process-row--center">
            <div class="bm-card">
                <span class="bm-badge bm-badge--blue">04</span>
                <h3 class="bm-card-title">Refine</h3>
                <p class="bm-card-desc">We incorporate your feedback and fine-tune every detail until your brand
                    identity feels perfect.</p>
            </div>
            <div class="bm-card">
                <span class="bm-badge bm-badge--dark">05</span>
                <h3 class="bm-card-title">Deliver</h3>
                <p class="bm-card-desc">We hand over all final files, brand guidelines, and assets ready to use across
                    every medium.</p>
            </div>
        </div>

    </div>
</section>
