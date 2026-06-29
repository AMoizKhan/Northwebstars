{{-- ═══════════════════════════════════════════
   FAQ SECTION — Banner + Accordion
═══════════════════════════════════════════ --}}

{{-- ─── Banner outer wrapper (creates space above for overflowing girl image) ─── --}}
<div class="faq-outer">
    <div class="faq-banner">
        <div class="faq-banner-inner">

            {{-- LEFT: Heading, Description, Button --}}
            <div class="faq-banner-content">
                <h2 class="faq-banner-title">
                    Expert Web Solutions,<br>
                    Built for Your Brand's Growth
                </h2>
                <p class="faq-banner-desc">
                    Connect with us for a free consultation. We design and develop
                    modern websites that help your business look professional,
                    build trust, and grow online.
                </p>
                <a href="/contact" class="faq-banner-btn" onclick="event.preventDefault(); typeof openContactModal === 'function' && openContactModal();">Get Free Consultation</a>
            </div>

        </div>

        {{-- Girl image — absolutely placed so she overflows above the blue box --}}
        <div class="faq-banner-image">
            <img src="{{ asset('images/banner2.png') }}" alt="Expert Web Solutions">
        </div>
    </div>
</div>

{{-- ─── FAQ Accordion ─── --}}
<section class="faq-section">

    <div class="faq-header">
        <h2 class="faq-title">Frequently Asked Questions</h2>
        <p class="faq-subtitle">Everything you need to know about working with us.</p>
    </div>

    <div class="faq-list">

        {{-- Item 1 --}}
        <div class="faq-item">
            <button class="faq-question" aria-expanded="false">
                <span>How long does it take to build a website?</span>
                <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer">
                <p>Most websites take between 2–4 weeks to complete, depending on the scope, number of pages, and how
                    quickly content and feedback are provided. We'll give you a clear timeline before we start.</p>
            </div>
        </div>

        {{-- Item 2 --}}
        <div class="faq-item">
            <button class="faq-question" aria-expanded="false">
                <span>Do you provide ongoing maintenance and support?</span>
                <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer">
                <p>Yes! We offer ongoing support and maintenance packages to keep your website secure, up-to-date, and
                    running smoothly after launch.</p>
            </div>
        </div>

        {{-- Item 3 --}}
        <div class="faq-item">
            <button class="faq-question" aria-expanded="false">
                <span>Will my website be mobile-friendly?</span>
                <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer">
                <p>Absolutely. Every website we build is fully responsive and optimized for all screen sizes — phones,
                    tablets, and desktops — so your visitors always get a great experience.</p>
            </div>
        </div>

        {{-- Item 4 --}}
        <div class="faq-item">
            <button class="faq-question" aria-expanded="false">
                <span>Can you help with SEO and digital marketing?</span>
                <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer">
                <p>Yes. We set up on-page SEO foundations on every project, and we also offer digital marketing services
                    including Google Ads, social media management, and content strategy.</p>
            </div>
        </div>

        {{-- Item 5 --}}
        <div class="faq-item">
            <button class="faq-question" aria-expanded="false">
                <span>What if I need changes after the site is live?</span>
                <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer">
                <p>No problem. We offer post-launch revision packages and ongoing support plans. Minor text or image
                    updates can often be handled quickly under your support agreement.</p>
            </div>
        </div>

        {{-- Item 6 --}}
        <div class="faq-item">
            <button class="faq-question" aria-expanded="false">
                <span>Do I own the website after it's built?</span>
                <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer">
                <p>Yes — 100%. Once the project is completed and final payment is received, you own all the code,
                    design, and content. We hand over everything, including credentials and source files.</p>
            </div>
        </div>

    </div>
</section>
<section class="website-hero-strip">

    <div class="hero-content">

        <div class="hero-icon-box">
            <img src="{{ asset('images/icons.png') }}" alt="Icon" class="hero-icon">


        </div>

        <h1>
            Ready to Build a Website That Grows Your
            <span>Business?</span>
        </h1>

        <p>
            Let’s create a high-performing digital experience that attracts, engages, and converts.
        </p>

        <a href="/contact" class="hero-btn">GET AN APPOINTMENT</a>

    </div>

    <div class="bottom-wave">
        <video class="wave-gif" autoplay muted loop playsinline>
            <source src="{{ asset('images/wave.mp4') }}" type="video/mp4">
        </video>
    </div>

</section>

{{-- ─── Accordion JS ─── --}}
<script>
    document.querySelectorAll('.faq-question').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var item = btn.closest('.faq-item');
            var answer = item.querySelector('.faq-answer');
            var icon = btn.querySelector('.faq-icon');
            var isOpen = btn.getAttribute('aria-expanded') === 'true';

            // Close all others
            document.querySelectorAll('.faq-item').forEach(function(el) {
                el.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
                el.querySelector('.faq-answer').style.maxHeight = null;
                el.querySelector('.faq-icon').textContent = '+';
                el.classList.remove('faq-item--open');
            });

            // Open clicked one (if it was closed)
            if (!isOpen) {
                btn.setAttribute('aria-expanded', 'true');
                answer.style.maxHeight = answer.scrollHeight + 'px';
                icon.textContent = '×';
                item.classList.add('faq-item--open');
            }
        });
    });
</script>
