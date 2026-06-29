<section class="sp-section">

    <div class="sp-header">
        <h2 class="sp-title">Affordable Packages Made Just for You</h2>
        <p class="sp-subtitle">NorthStar Web Labs offers flexible packages for every stage of growth.</p>
        <div class="sp-tabs">
            <button class="sp-tab sp-tab--active" data-target="plan-starter">Starter</button>
            <button class="sp-tab" data-target="plan-business">Business</button>
            <button class="sp-tab" data-target="plan-premium">Premium</button>
        </div>
    </div>

    <div class="sp-grid">

        {{-- Starter Plan --}}
        <div class="sp-card sp-plan-panel" id="plan-starter">
            <div class="sp-card-inner">
                <p class="sp-offer-label">limited time offer</p>
                <h3 class="sp-plan-name">Starter Website</h3>
                <div class="sp-price">
                    <span class="sp-currency">$</span><span class="sp-amount">299</span>
                </div>
                <ul class="sp-features">
                    <li><span class="sp-check">✓</span> Custom Homepage Design</li>
                    <li><span class="sp-check">✓</span> Up to 5 Pages</li>
                    <li><span class="sp-check">✓</span> Mobile Responsive Design</li>
                    <li><span class="sp-check">✓</span> Contact Form Setup</li>
                    <li><span class="sp-check">✓</span> Basic SEO Setup</li>
                    <li><span class="sp-check">✓</span> Social Media Links</li>
                    <li><span class="sp-check">✓</span> 2 Design Revisions</li>
                </ul>
                <div class="sp-buttons">
                    <a href="/contact" class="sp-btn-primary">Get Started</a>
                    <a href="/contact" class="sp-btn-secondary">Chat Now</a>
                </div>
            </div>
        </div>

        {{-- Business Plan (Best Seller) --}}
        <div class="sp-card sp-card--featured sp-plan-panel" id="plan-business">
            <div class="sp-badge">BEST SELLER</div>
            <div class="sp-card-inner">
                <p class="sp-offer-label">limited time offer</p>
                <h3 class="sp-plan-name">Business Website</h3>
                <div class="sp-price">
                    <span class="sp-currency">$</span><span class="sp-amount">599</span>
                </div>
                <ul class="sp-features">
                    <li><span class="sp-check">✓</span> Custom Homepage Design</li>
                    <li><span class="sp-check">✓</span> Up to 10 Pages</li>
                    <li><span class="sp-check">✓</span> Mobile Responsive Design</li>
                    <li><span class="sp-check">✓</span> Content Placement</li>
                    <li><span class="sp-check">✓</span> Basic SEO Setup</li>
                    <li><span class="sp-check">✓</span> Speed Optimization</li>
                    <li><span class="sp-check">✓</span> Unlimited Revisions</li>
                </ul>
                <div class="sp-buttons">
                    <a href="/contact" class="sp-btn-primary">Get Started</a>
                    <a href="/contact" class="sp-btn-secondary">Chat Now</a>
                </div>
            </div>
        </div>

        {{-- Premium Plan --}}
        <div class="sp-card sp-plan-panel" id="plan-premium">
            <div class="sp-card-inner">
                <p class="sp-offer-label">limited time offer</p>
                <h3 class="sp-plan-name">Premium Website</h3>
                <div class="sp-price">
                    <span class="sp-currency">$</span><span class="sp-amount">799</span>
                </div>
                <ul class="sp-features">
                    <li><span class="sp-check">✓</span> Premium Custom Design</li>
                    <li><span class="sp-check">✓</span> Up to 15 Pages</li>
                    <li><span class="sp-check">✓</span> Mobile Responsive Design</li>
                    <li><span class="sp-check">✓</span> SEO Friendly Structure</li>
                    <li><span class="sp-check">✓</span> Website Speed Setup</li>
                    <li><span class="sp-check">✓</span> Lead Form Integration</li>
                    <li><span class="sp-check">✓</span> 30 Days Support</li>
                </ul>
                <div class="sp-buttons">
                    <a href="/contact" class="sp-btn-primary">Get Started</a>
                    <a href="/contact" class="sp-btn-secondary">Chat Now</a>
                </div>
            </div>
        </div>

    </div>

</section>

<script>
(function () {
    var tabs = document.querySelectorAll('.sp-tab');
    var panels = document.querySelectorAll('.sp-plan-panel');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (t) { t.classList.remove('sp-tab--active'); });
            tab.classList.add('sp-tab--active');

            var targetId = tab.getAttribute('data-target');
            panels.forEach(function (panel) {
                panel.style.display = (panel.id === targetId) ? '' : 'none';
            });
        });
    });
})();
</script>
