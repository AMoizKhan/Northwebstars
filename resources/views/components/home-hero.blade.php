<section class="home-hero">

    {{-- ─── Hero Inner (2-column grid) ─── --}}
    <div class="hero-inner">

        {{-- LEFT: Heading, Description, Button, Trust Ratings --}}
        <div class="hero-left-content">

            <h1>
                Smart <br>
                <span id="typewriter-text"></span><span class="typewriter-cursor">|</span> <br>
                For Brands <br>
                Ready To <br>
                Grow
            </h1>

            <p>
                NorthStar WebLabs designs and develops modern websites, eCommerce stores,
                branding systems, and digital solutions that help businesses look professional,
                build trust, and convert visitors into customers.
            </p>

            <a href="/contact" class="hero-project-btn">
                Start Your Project
            </a>

            {{-- Trust Ratings (Clutch · GoodFirms · Trustpilot · Google) --}}
            {{-- Upload trust-logos.png to public/images/ --}}
            <div class="hero-ratings">
                <img
                    class="hero-trust-image"
                    src="{{ asset('images/trust-logos.png') }}"
                    alt="Clutch · GoodFirms · Trustpilot · Google ratings"
                >
            </div>
        </div>

        {{-- RIGHT: Continuously scrolling gallery --}}
        <div class="hero-right-image">
            <div class="hero-slide-track">
                {{-- Set 1 --}}
                <img src="{{ asset('images/home1.png') }}" alt="NorthStar Preview" class="hero1-img">
                <img src="{{ asset('images/home2.png') }}" alt="NorthStar Preview" class="hero1-img">
                <img src="{{ asset('images/home3.png') }}" alt="NorthStar Preview" class="hero1-img">
                <img src="{{ asset('images/home4.png') }}" alt="NorthStar Preview" class="hero1-img">
                <img src="{{ asset('images/home5.png') }}" alt="NorthStar Preview" class="hero1-img">
                <img src="{{ asset('images/home6.png') }}" alt="NorthStar Preview" class="hero1-img">
                {{-- Set 2 (duplicate for seamless loop) --}}
                <img src="{{ asset('images/home1.png') }}" alt="NorthStar Preview" class="hero1-img">
                <img src="{{ asset('images/home2.png') }}" alt="NorthStar Preview" class="hero1-img">
                <img src="{{ asset('images/home3.png') }}" alt="NorthStar Preview" class="hero1-img">
                <img src="{{ asset('images/home4.png') }}" alt="NorthStar Preview" class="hero1-img">
                <img src="{{ asset('images/home5.png') }}" alt="NorthStar Preview" class="hero1-img">
                <img src="{{ asset('images/home6.png') }}" alt="NorthStar Preview" class="hero1-img">
            </div>
        </div>

    </div>{{-- /hero-inner --}}

    {{-- ─── Trusted By Strip ─── --}}
    <div class="hero-trusted-by">
        <p class="trusted-heading">Trusted By</p>

        <div class="trusted-brands-box">
            <div class="brands-track">
                {{-- Set 1 --}}
                <span class="brand-item brand-sony"><img src="{{ asset('images/sony.png') }}" alt="Sony"></span>
                <span class="brand-sep"></span>
                <span class="brand-item brand-tissot"><img src="{{ asset('images/tissot.png') }}" alt="Tissot"></span>
                <span class="brand-sep"></span>
                <span class="brand-item brand-goodfirms"><img src="{{ asset('images/goodfirms.png') }}" alt="GoodFirms"></span>
                <span class="brand-sep"></span>
                <span class="brand-item brand-michaels"><img src="{{ asset('images/Michaels.png') }}" alt="Michaels"></span>
                <span class="brand-sep"></span>
                <span class="brand-item brand-walmart"><img src="{{ asset('images/Walmart.png') }}" alt="Walmart"></span>
                <span class="brand-sep"></span>
                <span class="brand-item brand-politico"><img src="{{ asset('images/POLITICO.png') }}" alt="Politico"></span>
                <span class="brand-sep"></span>
                {{-- Set 2 (duplicate for seamless loop) --}}
                <span class="brand-item brand-sony"><img src="{{ asset('images/sony.png') }}" alt="Sony"></span>
                <span class="brand-sep"></span>
                <span class="brand-item brand-tissot"><img src="{{ asset('images/tissot.png') }}" alt="Tissot"></span>
                <span class="brand-sep"></span>
                <span class="brand-item brand-goodfirms"><img src="{{ asset('images/goodfirms.png') }}" alt="GoodFirms"></span>
                <span class="brand-sep"></span>
                <span class="brand-item brand-michaels"><img src="{{ asset('images/Michaels.png') }}" alt="Michaels"></span>
                <span class="brand-sep"></span>
                <span class="brand-item brand-walmart"><img src="{{ asset('images/Walmart.png') }}" alt="Walmart"></span>
                <span class="brand-sep"></span>
                <span class="brand-item brand-politico"><img src="{{ asset('images/POLITICO.png') }}" alt="Politico"></span>
            </div>
        </div>
    </div>

    {{-- Decorative corner frame --}}
    <img class="hero-frame" src="{{ asset('images/Frame8.png') }}" alt="">

</section>

<style>
    #typewriter-text,
    .typewriter-cursor {
        white-space: nowrap;
    }
    .typewriter-cursor {
        display: inline;
        font-weight: 300;
        animation: tw-blink 0.7s step-end infinite;
        margin-left: 1px;
    }
    @keyframes tw-blink {
        0%, 100% { opacity: 1; }
        50%       { opacity: 0; }
    }
</style>

<script>
    (function () {
        var el          = document.getElementById('typewriter-text');
        var words       = ['Web Solutions', 'Digital Experiences', 'Web Experiences', 'Digital Solutions'];
        var wordIndex   = 0;
        var i           = 0;
        var deleting    = false;
        var typeDelay   = 100;
        var deleteDelay = 60;
        var pauseDelay  = 1800;

        function tick() {
            var current = words[wordIndex];
            if (!deleting) {
                el.textContent = current.slice(0, i + 1);
                i++;
                if (i === current.length) {
                    deleting = true;
                    setTimeout(tick, pauseDelay);
                    return;
                }
                setTimeout(tick, typeDelay);
            } else {
                el.textContent = current.slice(0, i - 1);
                i--;
                if (i === 0) {
                    deleting = false;
                    wordIndex = (wordIndex + 1) % words.length;
                    setTimeout(tick, 400);
                    return;
                }
                setTimeout(tick, deleteDelay);
            }
        }

        tick();
    })();
</script>

<script>
    (function () {
        function setHeroScrollDist() {
            var track = document.querySelector('.hero-slide-track');
            if (!track) return;
            var style = window.getComputedStyle(track);
            if (style.flexDirection === 'row') return; // mobile uses fixed-width CSS calc
            var imgs = track.querySelectorAll('.hero1-img');
            if (imgs.length < 6) return;
            var gap = 32;
            var dist = 0;
            for (var i = 0; i < 6; i++) {
                dist += imgs[i].offsetHeight + gap;
            }
            document.documentElement.style.setProperty('--hero-scroll-dist', '-' + dist + 'px');
        }

        // Wait for images to load, then calculate
        window.addEventListener('load', function () {
            setHeroScrollDist();
        });
        window.addEventListener('resize', function () {
            setHeroScrollDist();
        });
    })();
</script>
