<section class="case-studies-section">

    {{-- Heading outside the dark bg --}}
    <h2 class="case-studies-heading">Our Case Studies</h2>

    {{-- Dark bg box with images --}}
    <div class="case-studies-dark-box">
        <div class="case-studies-grid">

            {{-- Col 1: narrow --}}
            <div class="case-study-card">
                <img src="{{ asset('images/case1.1.png') }}" alt="Case Study 1">
            </div>

            {{-- Col 2: wide center --}}
            <div class="case-study-card">
                <img src="{{ asset('images/case1.png') }}" alt="Case Study 2">
            </div>



            {{-- Col 4: two images stacked vertically --}}
            <div class="case-study-stack">
                <div class="case-study-card">
                    <div class="sales-chart-widget" data-sales-widget-2>
                        <div class="sales-chart-top">
                            <div>
                                <span class="sales-chart-label">Total Sales</span>
                                <span class="sales-chart-value">$<span class="sales-count-2">0</span>k</span>
                            </div>
                            {{-- <span class="sales-chart-badge">&#8679; 14%</span> --}}
                        </div>
                        <svg class="sales-chart-svg" viewBox="0 0 263 72" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                            <defs>
                                <linearGradient id="areaGradCS2" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#00e676" stop-opacity="0.4"/>
                                    <stop offset="100%" stop-color="#00e676" stop-opacity="0.02"/>
                                </linearGradient>
                                <clipPath id="revealClip2">
                                    <rect class="reveal-rect" x="0" y="0" width="263" height="72"/>
                                </clipPath>
                            </defs>
                            <path class="s-area"
                                d="M 10,72 L 10,58 C 22,54 34,51 46,48 C 58,45 70,40 82,36 C 94,32 106,27 118,24 C 130,21 142,17 154,14 C 166,11 178,8 190,6 C 202,4 214,3 226,2 C 235,1 244,0.5 253,0 L 253,72 Z"
                                fill="url(#areaGradCS2)" clip-path="url(#revealClip2)"/>
                            <path class="s-line"
                                d="M 10,58 C 22,54 34,51 46,48 C 58,45 70,40 82,36 C 94,32 106,27 118,24 C 130,21 142,17 154,14 C 166,11 178,8 190,6 C 202,4 214,3 226,2 C 235,1 244,0.5 253,0"
                                fill="none" stroke="#00e676" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"/>
                            <circle class="s-dot" cx="253" cy="0" r="3.5" fill="#00e676"/>
                        </svg>
                    </div>
                </div>
                <div class="case-study-card">
                    <img src="{{ asset('images/role.png') }}" alt="Case Study 5">
                </div>
            </div>

        </div>

        <div class="case-studies-grid">

            {{-- Col 1: narrow --}}
            <div class="case-study-card">
                <img src="{{ asset('images/case2.1.png') }}" alt="Case Study 1">
            </div>

            {{-- Col 2: wide center --}}
            <div class="case-study-card">
                <img src="{{ asset('images/case2.png') }}" alt="Case Study 2">
            </div>



            {{-- Col 4: two images stacked vertically --}}
            <div class="case-study-stack">
                <div class="case-study-card">
                    <div class="sales-chart-widget" data-sales-widget>
                        <div class="sales-chart-top">
                            <div>
                                <span class="sales-chart-label">Total Sales</span>
                                <span class="sales-chart-value">$<span class="sales-count">0</span>k</span>
                            </div>
                            {{-- <span class="sales-chart-badge">&#8679; 18%</span> --}}
                        </div>
                        <svg class="sales-chart-svg" viewBox="0 0 263 72" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                            <defs>
                                <linearGradient id="areaGradCS" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#00e676" stop-opacity="0.4"/>
                                    <stop offset="100%" stop-color="#00e676" stop-opacity="0.02"/>
                                </linearGradient>
                                <clipPath id="revealClip">
                                    <rect class="reveal-rect" x="0" y="0" width="263" height="72"/>
                                </clipPath>
                            </defs>
                            {{-- Area fill under the line --}}
                            <path class="s-area"
                                d="M 10,72 L 10,58 C 22,54 34,51 46,48 C 58,45 70,40 82,36 C 94,32 106,27 118,24 C 130,21 142,17 154,14 C 166,11 178,8 190,6 C 202,4 214,3 226,2 C 235,1 244,0.5 253,0 L 253,72 Z"
                                fill="url(#areaGradCS)" clip-path="url(#revealClip)"/>
                            {{-- Trend line --}}
                            <path class="s-line"
                                d="M 10,58 C 22,54 34,51 46,48 C 58,45 70,40 82,36 C 94,32 106,27 118,24 C 130,21 142,17 154,14 C 166,11 178,8 190,6 C 202,4 214,3 226,2 C 235,1 244,0.5 253,0"
                                fill="none" stroke="#00e676" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"/>
                            {{-- Glowing dot at the peak --}}
                            <circle class="s-dot" cx="253" cy="0" r="3.5" fill="#00e676"/>
                        </svg>
                    </div>
                </div>
                <div class="case-study-card case-study-card--tall">
                    <img src="{{ asset('images/case2.3.png') }}" alt="Case Study 5">
                </div>
            </div>

        </div>
    </div>

</section>

<script>
(function () {
    function initSalesWidget(selector, countSelector, target) {
        var widget = document.querySelector(selector);
        if (!widget) return;
        var countEl = widget.querySelector(countSelector);
        var done = false;

        function animate() {
            if (done) return;
            done = true;
            widget.classList.add('is-animated');
            var duration = 1300, start = null;
            function tick(ts) {
                if (!start) start = ts;
                var p = Math.min((ts - start) / duration, 1);
                var eased = 1 - Math.pow(1 - p, 3);
                countEl.textContent = Math.round(eased * target);
                if (p < 1) requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);
        }

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                if (entries[0].isIntersecting) animate();
            }, { threshold: 0.4 }).observe(widget);
        } else {
            animate();
        }
    }

    initSalesWidget('[data-sales-widget]',   '.sales-count',   205);
    initSalesWidget('[data-sales-widget-2]', '.sales-count-2', 175);
})();
</script>
