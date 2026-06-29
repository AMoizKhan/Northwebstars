<section class="portfolio-section">
    <div class="portfolio-container">

        {{-- ── Header: Title + Filter Buttons ── --}}
        <div class="portfolio-header">

            <h2 class="portfolio-title">We Have Helped Business Perform Better</h2>

            <div class="portfolio-filters">
                <button class="filter-btn active" data-category="all">Auto Mobile</button>
                <button class="filter-btn" data-category="beauty">Beauty</button>
                <button class="filter-btn" data-category="cleaning">Cleaning</button>
                <button class="filter-btn" data-category="construction">Construction</button>
                <button class="filter-btn" data-category="consultancy">Consultancy</button>
                <button class="filter-btn" data-category="creative">Creative</button>
                <button class="filter-btn" data-category="education">Education</button>
                <button class="filter-btn" data-category="entertainment">Entertainment</button>
                <button class="filter-btn" data-category="fashion">Fashion</button>
                <button class="filter-btn" data-category="finance">Finance</button>
            </div>

        </div>

        {{-- ── Projects Grid ── --}}
        {{-- Upload project images to public/images/ as project1.png, project2.png … --}}
        <div class="portfolio-grid" id="portfolioGrid">

            <div class="portfolio-item" data-category="beauty entertainment">
                <img src="{{ asset('images/project1.png') }}" alt="Project 1">
                <div class="portfolio-overlay">
                    <span>View Project</span>
                </div>
            </div>

            <div class="portfolio-item" data-category="cleaning fashion">
                <img src="{{ asset('images/project2.png') }}" alt="Project 2">
                <div class="portfolio-overlay">
                    <span>View Project</span>
                </div>
            </div>

            <div class="portfolio-item" data-category="construction finance">
                <img src="{{ asset('images/project3.png') }}" alt="Project 3">
                <div class="portfolio-overlay">
                    <span>View Project</span>
                </div>
            </div>

            <div class="portfolio-item" data-category="beauty consultancy">
                <img src="{{ asset('images/project4.png') }}" alt="Project 4">
                <div class="portfolio-overlay">
                    <span>View Project</span>
                </div>
            </div>

            <div class="portfolio-item" data-category="cleaning construction">
                <img src="{{ asset('images/project5.png') }}" alt="Project 5">
                <div class="portfolio-overlay">
                    <span>View Project</span>
                </div>
            </div>

            <div class="portfolio-item" data-category="consultancy creative">
                <img src="{{ asset('images/project6.png') }}" alt="Project 6">
                <div class="portfolio-overlay">
                    <span>View Project</span>
                </div>
            </div>

            <div class="portfolio-item" data-category="creative education">
                <img src="{{ asset('images/project7.png') }}" alt="Project 7">
                <div class="portfolio-overlay">
                    <span>View Project</span>
                </div>
            </div>

            <div class="portfolio-item" data-category="fashion education">
                <img src="{{ asset('images/project8.png') }}" alt="Project 8">
                <div class="portfolio-overlay">
                    <span>View Project</span>
                </div>
            </div>

            <div class="portfolio-item" data-category="entertainment finance">
                <img src="{{ asset('images/project9.png') }}" alt="Project 9">
                <div class="portfolio-overlay">
                    <span>View Project</span>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
(function () {
    var buttons = document.querySelectorAll('.portfolio-filters .filter-btn');
    var items   = document.querySelectorAll('#portfolioGrid .portfolio-item');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            buttons.forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');

            var category = this.dataset.category;

            items.forEach(function (item) {
                var cats = item.dataset.category ? item.dataset.category.split(' ') : [];
                var show = category === 'all' || cats.indexOf(category) !== -1;
                item.style.display = show ? '' : 'none';
            });
        });
    });
})();
</script>
