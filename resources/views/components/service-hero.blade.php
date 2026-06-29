<section class="service-hero">
    <div class="service-hero-content">

        <h1 class="service-hero-title">
            Enhancing Web Solutions<br>
            to&nbsp;<span class="service-hero-highlight" id="typing-highlight"></span><span class="typing-cursor"></span>
        </h1>

        <div class="service-hero-cta-row">
            <img src="{{ asset('images/Arrow.svg') }}" class="service-hero-arrow" alt="" aria-hidden="true">

            <a href="/contact" class="service-hero-btn">Get a Quotation</a>
        </div>

    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var el = document.getElementById('typing-highlight');
        var text = 'Grow Your Business Online';
        var i = 0;
        var deleting = false;

        if (!el) return;

        el.textContent = '';

        function tick() {
            if (!deleting) {
                el.textContent = text.slice(0, ++i);

                if (i === text.length) {
                    deleting = true;
                    setTimeout(tick, 1500);
                    return;
                }

                setTimeout(tick, 60);
            } else {
                el.textContent = text.slice(0, --i);

                if (i === 0) {
                    deleting = false;
                    setTimeout(tick, 500);
                    return;
                }

                setTimeout(tick, 35);
            }
        }

        tick();
    });
</script>
