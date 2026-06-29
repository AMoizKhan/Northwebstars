<section class="db-section">
    <div class="db-container">
        <div class="db-left">
            <h2 class="db-title">Let's Discuss About<br>Your Project!</h2>
            <p class="db-desc">NorthStar Web Labs is here to create a digital solution that helps your business stand out and grow online.</p>
            <a href="/contact" class="db-btn">Get a Quotation</a>
            <p class="db-call">or call us at: <a href="tel:18000000000" class="db-call-link">1-800-000-0000</a></p>
        </div>
    </div>

    <div class="db-right">
        <div class="db-laptop-wrapper">
            <img src="{{ asset('images/laptop.png') }}" alt="Project devices mockup" class="db-image">
            <div class="db-laptop-screen">
                <div class="db-laptop-track">
                    <img src="{{ asset('images/home1.png') }}" alt="" class="db-screen-img">
                    <img src="{{ asset('images/home2.png') }}" alt="" class="db-screen-img">
                    <img src="{{ asset('images/home3.png') }}" alt="" class="db-screen-img">
                    <img src="{{ asset('images/home4.png') }}" alt="" class="db-screen-img">
                    <img src="{{ asset('images/home5.png') }}" alt="" class="db-screen-img">
                    <img src="{{ asset('images/home6.png') }}" alt="" class="db-screen-img">
                    {{-- duplicate for seamless loop --}}
                    <img src="{{ asset('images/home1.png') }}" alt="" class="db-screen-img">
                    <img src="{{ asset('images/home2.png') }}" alt="" class="db-screen-img">
                    <img src="{{ asset('images/home3.png') }}" alt="" class="db-screen-img">
                    <img src="{{ asset('images/home4.png') }}" alt="" class="db-screen-img">
                    <img src="{{ asset('images/home5.png') }}" alt="" class="db-screen-img">
                    <img src="{{ asset('images/home6.png') }}" alt="" class="db-screen-img">
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    function setScrollDist() {
        var track = document.querySelector('.db-laptop-track');
        if (!track) return;
        var imgs = track.querySelectorAll('.db-screen-img');
        if (imgs.length < 6) return;
        var dist = 0;
        for (var i = 0; i < 6; i++) {
            dist += imgs[i].offsetHeight;
        }
        if (dist > 0) {
            document.documentElement.style.setProperty('--db-scroll-dist', '-' + dist + 'px');
        }
    }
    window.addEventListener('load', setScrollDist);
    window.addEventListener('resize', setScrollDist);
})();
</script>
