<section class="ow-cards-section">
    <div class="ow-cards-wrapper">

        {{-- Card 1: Business Website Design --}}
        <div class="ow-card">
            <div class="ow-card-top">
                <span class="ow-tag">Website Design</span>
                <a href="#" class="ow-arrow-btn">&#x2197;</a>
            </div>
            <div class="ow-ghost-text">Business<br>Website</div>
            <div class="ow-mockup">
                <img src="{{ asset('images/ourwork-1.png') }}" alt="Business Website Design">
            </div>
            <div class="ow-card-bottom">
                <h3 class="ow-card-title">Business Website Design</h3>
                <p class="ow-card-desc">Custom website design for a modern service brand focused on clarity and trust.</p>
            </div>
        </div>

        {{-- Card 2: E-Commerce --}}
        <div class="ow-card">
            <div class="ow-card-top">
                <span class="ow-tag">E-Commerce</span>
                <a href="#" class="ow-arrow-btn">&#x2197;</a>
            </div>
            <div class="ow-ghost-text">Online<br>Store</div>
            <div class="ow-mockup">
                <img src="{{ asset('images/ourwork-2.png') }}" alt="E-Commerce Website">
            </div>
            <div class="ow-card-bottom">
                <h3 class="ow-card-title">E-Commerce Website</h3>
                <p class="ow-card-desc">Conversion-focused online store designed to improve product discovery and sales.</p>
            </div>
        </div>

        {{-- Card 3: Branding --}}
        <div class="ow-card">
            <div class="ow-card-top">
                <span class="ow-tag">Branding</span>
                <a href="#" class="ow-arrow-btn">&#x2197;</a>
            </div>
            <div class="ow-ghost-text">Brand<br>Identity</div>
            <div class="ow-mockup">
                <img src="{{ asset('images/ourwork-3.png') }}" alt="Logo & Branding">
            </div>
            <div class="ow-card-bottom">
                <h3 class="ow-card-title">Logo & Branding</h3>
                <p class="ow-card-desc">Strategic brand identity design crafted to create a professional first impression.</p>
            </div>
        </div>

    </div>
</section>

<script>
(function () {
    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('ow-card--visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.2 });

    document.querySelectorAll('.ow-card').forEach(function (card) {
        observer.observe(card);
    });
})();
</script>
