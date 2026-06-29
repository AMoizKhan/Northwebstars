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
            Let's create a high-performing digital experience that attracts, engages, and converts.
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
