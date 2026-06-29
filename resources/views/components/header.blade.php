<header class="site-header">
    <div class="header-container">

        <div class="header-logo">
            <a href="/">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
            </a>
        </div>

        <nav class="header-nav">
            <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
            <a href="/about" class="{{ request()->is('about') ? 'active' : '' }}">About</a>
            <a href="/package" class="{{ request()->is('package') ? 'active' : '' }}">Package</a>
            <div class="nav-dropdown">
                <a href="/services" class="{{ request()->is('services') || request()->is('website-Designs') || request()->is('website-development') || request()->is('e-commerce') || request()->is('logo-branding') || request()->is('ui-ux-design') || request()->is('content-writing') || request()->is('website-maintenance') || request()->is('website-redesign') || request()->is('shopify-development') || request()->is('landing-page-design') || request()->is('web-app-development') || request()->is('social-media-creatives') || request()->is('speed-optimization') || request()->is('seo-aeo') ? 'active' : '' }}">Services <span class="nav-caret">▾</span></a>
                <div class="nav-dropdown-menu">
                    <a href="/content-writing">Content Writing</a>
                    <a href="/e-commerce">E-Commerce</a>
                    <a href="/landing-page-design">Landing Page Design</a>
                    <a href="/logo-branding">Logo &amp; Branding</a>
                    <a href="/seo-aeo">SEO &amp; AEO</a>
                    <a href="/shopify-development">Shopify Development</a>
                    <a href="/social-media-creatives">Social Media Creatives</a>
                    <a href="/speed-optimization">Speed Optimization</a>
                    <a href="/ui-ux-design">UI/UX Design</a>
                    <a href="/web-app-development">Web App Development</a>
                    <a href="/website-Designs">Website Design</a>
                    <a href="/website-development">Website Development</a>
                    <a href="/website-maintenance">Website Maintenance</a>
                    <a href="/website-redesign">Website Redesign</a>
                </div>
            </div>
            <a href="/our-work" class="{{ request()->is('our-work') ? 'active' : '' }}">Our Work</a>
            <a href="/contact" class="{{ request()->is('contact') ? 'active' : '' }}">Contact</a>
        </nav>

        <div class="header-action">
            <a href="/contact" class="get-touch-btn {{ request()->is('contact') ? 'active-btn' : '' }}">
                Get in Touch
            </a>
        </div>

        <button class="hamburger" id="hamburgerBtn" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>

    </div>

    <div class="mobile-menu" id="mobileMenu">
        <nav class="mobile-nav">
            <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
            <a href="/about" class="{{ request()->is('about') ? 'active' : '' }}">About</a>
            <a href="/package" class="{{ request()->is('package') ? 'active' : '' }}">Package</a>
            <div class="mobile-nav-dropdown">
                <div class="mobile-services-row">
                    <a href="/services" class="mobile-services-link {{ request()->is('services') || request()->is('website-Designs') || request()->is('website-development') || request()->is('e-commerce') || request()->is('logo-branding') || request()->is('ui-ux-design') || request()->is('content-writing') || request()->is('website-maintenance') || request()->is('website-redesign') || request()->is('shopify-development') || request()->is('landing-page-design') || request()->is('web-app-development') || request()->is('social-media-creatives') || request()->is('speed-optimization') || request()->is('seo-aeo') ? 'active' : '' }}">Services</a>
                    <button class="mobile-caret-btn" id="servicesDropdownBtn" aria-expanded="false">
                        <span class="mobile-nav-caret">▾</span>
                    </button>
                </div>
                <div class="mobile-nav-dropdown-menu" id="servicesDropdownMenu">
                    <a href="/content-writing">Content Writing</a>
                    <a href="/e-commerce">E-Commerce</a>
                    <a href="/landing-page-design">Landing Page Design</a>
                    <a href="/logo-branding">Logo &amp; Branding</a>
                    <a href="/seo-aeo">SEO &amp; AEO</a>
                    <a href="/shopify-development">Shopify Development</a>
                    <a href="/social-media-creatives">Social Media Creatives</a>
                    <a href="/speed-optimization">Speed Optimization</a>
                    <a href="/ui-ux-design">UI/UX Design</a>
                    <a href="/web-app-development">Web App Development</a>
                    <a href="/website-Designs">Website Design</a>
                    <a href="/website-development">Website Development</a>
                    <a href="/website-maintenance">Website Maintenance</a>
                    <a href="/website-redesign">Website Redesign</a>
                </div>
            </div>
            <a href="/our-work" class="{{ request()->is('our-work') ? 'active' : '' }}">Our Work</a>
            <a href="/contact" class="{{ request()->is('contact') ? 'active' : '' }}">Contact</a>
            <a href="/contact" class="mobile-cta-btn {{ request()->is('contact') ? 'active-btn' : '' }}">Get in Touch</a>
        </nav>
    </div>
</header>

<script>
    (function () {
        var btn         = document.getElementById('hamburgerBtn');
        var menu        = document.getElementById('mobileMenu');
        var servicesBtn = document.getElementById('servicesDropdownBtn');
        var servicesMnu = document.getElementById('servicesDropdownMenu');

        function closeMenu() {
            menu.classList.remove('open');
            btn.classList.remove('open');
            btn.setAttribute('aria-expanded', 'false');
        }

        btn.addEventListener('click', function () {
            var open = menu.classList.toggle('open');
            btn.classList.toggle('open', open);
            btn.setAttribute('aria-expanded', open);
        });

        servicesBtn.addEventListener('click', function () {
            var open = servicesMnu.classList.toggle('open');
            servicesBtn.classList.toggle('open', open);
            servicesBtn.setAttribute('aria-expanded', String(open));
        });

        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });

        // 2-second hover linger for desktop Services dropdown
        var navDropdown  = document.querySelector('.nav-dropdown');
        var closeTimer;
        navDropdown.addEventListener('mouseenter', function () {
            clearTimeout(closeTimer);
            navDropdown.classList.add('nav-dropdown--open');
        });
        navDropdown.addEventListener('mouseleave', function () {
            closeTimer = setTimeout(function () {
                navDropdown.classList.remove('nav-dropdown--open');
            }, 2000);
        });
    })();
</script>
