<section class="service-hero pkg-hero">
    <div class="service-hero-content">

        <h1 class="service-hero-title">
            Digital Projects <br>
            <span class="service-hero-highlight" id="typing-highlight"></span><span class="typing-cursor"></span>
        </h1>

        <div class="service-hero-cta-row">
            <img
                src="{{ asset('images/Arrow.svg') }}"
                alt=""
                class="service-hero-arrow"
                aria-hidden="true"
            >
            <a href="/contact" class="service-hero-btn">Start Your Project</a>
        </div>

    </div>
</section>

<style>
.typing-cursor {
    display: inline-block;
    width: 3px;
    height: 0.75em;
    background: linear-gradient(180deg, #4333ff 0%, #048ef7 100%);
    margin-left: 4px;
    vertical-align: middle;
    border-radius: 1px;
    animation: cursor-blink 0.75s step-end infinite;
}
@keyframes cursor-blink {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var el       = document.getElementById('typing-highlight');
    var text     = 'Designed to Perform Better';
    var i        = 0;
    var deleting = false;

    if (!el) return;
    el.textContent = '';

    function tick() {
        if (!deleting) {
            el.textContent = text.slice(0, ++i);
            if (i === text.length) { deleting = true; setTimeout(tick, 1500); return; }
            setTimeout(tick, 60);
        } else {
            el.textContent = text.slice(0, --i);
            if (i === 0) { deleting = false; setTimeout(tick, 500); return; }
            setTimeout(tick, 35);
        }
    }

    tick();
});
</script>

<div class="pkg-hero-stage">
    <div class="pkg-hero-images">
        <img src="{{ asset('images/our-work.png') }}" alt="" style="width:100%;height:auto;display:block;">
    </div>
</div>

<section class="journey-strip journey-strip--dual">

    {{-- Row 1: scrolls LEFT --}}
    <div class="journey-track journey-track--left">
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">BUILDING BRANDS THAT GROW</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">BUILDING BRANDS THAT GROW</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">BUILDING BRANDS THAT GROW</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">BUILDING BRANDS THAT GROW</span>
        <span class="journey-dot">✦</span>
    </div>

</section>
