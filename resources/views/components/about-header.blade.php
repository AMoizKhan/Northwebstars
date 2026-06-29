<header class="about-site-header">
    <div class="about-header-container">

        <div class="about-header-logo">
            <a href="/"><img src="{{ asset('images/logo2.svg') }}" alt="Northstar"></a>
        </div>

        <nav class="about-header-nav">
            <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
            <a href="/about" class="{{ request()->is('about') ? 'active' : '' }}">About</a>
            <a href="/package" class="{{ request()->is('package') ? 'active' : '' }}">Package</a>
            <div class="about-nav-dropdown">
                <a href="/services" class="{{ request()->is('services') || request()->is('e-commerce') || request()->is('logo-branding') || request()->is('ui-ux-design') || request()->is('content-writing') || request()->is('website-maintenance') || request()->is('website-redesign') || request()->is('shopify-development') || request()->is('landing-page-design') || request()->is('web-app-development') || request()->is('social-media-creatives') || request()->is('speed-optimization') || request()->is('seo-aeo') ? 'active' : '' }}">Services <span class="about-nav-caret">▾</span></a>
                <div class="about-nav-dropdown-menu">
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

        <div class="about-header-action">
            <a href="/contact" class="about-get-touch-btn {{ request()->is('contact') ? 'active-btn' : '' }}">Get In Touch</a>
        </div>

        <button class="about-hamburger" id="aboutHamburgerBtn" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>

    </div>

    <div class="about-mobile-menu" id="aboutMobileMenu">
        <nav class="about-mobile-nav">
            <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
            <a href="/about" class="{{ request()->is('about') ? 'active' : '' }}">About</a>
            <a href="/package" class="{{ request()->is('package') ? 'active' : '' }}">Package</a>
            <div class="about-mobile-nav-dropdown">
                <div class="about-mobile-services-row">
                    <a href="/services" class="about-mobile-services-link {{ request()->is('services') || request()->is('website-Designs') || request()->is('website-development') || request()->is('e-commerce') || request()->is('logo-branding') || request()->is('ui-ux-design') || request()->is('content-writing') || request()->is('website-maintenance') || request()->is('website-redesign') || request()->is('shopify-development') || request()->is('landing-page-design') || request()->is('web-app-development') || request()->is('social-media-creatives') || request()->is('speed-optimization') || request()->is('seo-aeo') ? 'active' : '' }}">Services</a>
                    <button class="about-mobile-caret-btn" id="aboutServicesDropdownBtn" aria-expanded="false">
                        <span class="about-mobile-nav-caret">▾</span>
                    </button>
                </div>
                <div class="about-mobile-nav-dropdown-menu" id="aboutServicesDropdownMenu">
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
            <a href="/contact" class="about-mobile-cta-btn {{ request()->is('contact') ? 'active-btn' : '' }}">Get In Touch</a>
        </nav>
    </div>
</header>

<script>
    (function () {
        var btn         = document.getElementById('aboutHamburgerBtn');
        var menu        = document.getElementById('aboutMobileMenu');
        var servicesBtn = document.getElementById('aboutServicesDropdownBtn');
        var servicesMnu = document.getElementById('aboutServicesDropdownMenu');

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
        var aboutNavDropdown = document.querySelector('.about-nav-dropdown');
        var aboutCloseTimer;
        aboutNavDropdown.addEventListener('mouseenter', function () {
            clearTimeout(aboutCloseTimer);
            aboutNavDropdown.classList.add('about-nav-dropdown--open');
        });
        aboutNavDropdown.addEventListener('mouseleave', function () {
            aboutCloseTimer = setTimeout(function () {
                aboutNavDropdown.classList.remove('about-nav-dropdown--open');
            }, 2000);
        });
    })();
</script>
