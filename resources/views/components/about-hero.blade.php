<section class="about-hero">
    <div class="about-hero-content">



        <h1 class="about-hero-title">
            We Build Digital<br>
            Experiences <span class="about-hero-highlight" id="about-typing"></span>
        </h1>

<script>
(function () {
    var fullText = 'That Guide Brands\nForward';
    var displayed = '';
    var deleting = false;

    function render(el) {
        var html = displayed.replace(/\n/g, ' <br>');
        el.innerHTML = html + '<span class="typing-cursor"></span>';
    }

    function tick() {
        var el = document.getElementById('about-typing');
        if (!el) return;

        if (!deleting) {
            if (displayed.length < fullText.length) {
                displayed = fullText.slice(0, displayed.length + 1);
                render(el);
                setTimeout(tick, 80);
            } else {
                setTimeout(function () { deleting = true; tick(); }, 1800);
            }
        } else {
            if (displayed.length > 0) {
                displayed = displayed.slice(0, -1);
                render(el);
                setTimeout(tick, 45);
            } else {
                setTimeout(function () { deleting = false; tick(); }, 500);
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', tick);
    } else {
        tick();
    }
})();
</script>



    </div>
</section>
