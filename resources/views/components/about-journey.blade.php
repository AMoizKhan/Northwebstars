{{-- ─── Journey Marquee Strip ─── --}}
<section class="journey-strip">
    <div class="journey-track">

        {{-- Set 1 --}}
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>

        {{-- Set 2 (duplicate for seamless infinite loop) --}}
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>
        <span class="journey-item">DESIGNING WEBSITES THAT CONVERT</span>
        <span class="journey-dot">✦</span>

    </div>
</section>

{{-- ─── Our Journey Steps ─── --}}
<section class="our-journey">
    <div class="our-journey-inner">

        <h2 class="our-journey-title">Our Journey</h2>

        <div class="oj-timeline">

            {{-- Step 01 — Vision (card LEFT, number RIGHT) --}}
            <div class="oj-row oj-row--left">
                <div class="oj-card">
                    <h3 class="oj-card-title">Vision</h3>
                    <p class="oj-card-text">We start by learning about your business, goals, audience, and digital needs
                        to create the right direction.</p>
                </div>
                <div class="oj-center">
                    <button class="oj-btn" aria-label="Step 01">01</button>
                </div>
                <div class="oj-empty"></div>
            </div>

            {{-- Step 02 — Strategy (number LEFT, card RIGHT) --}}
            <div class="oj-row oj-row--right">
                <div class="oj-empty"></div>
                <div class="oj-center">
                    <button class="oj-btn" aria-label="Step 02">02</button>
                </div>
                <div class="oj-card">
                    <h3 class="oj-card-title">Strategy</h3>
                    <p class="oj-card-text">Our team creates modern, clean, & brand-focused designs that make your
                        business look professional online.</p>
                </div>
            </div>

            {{-- Step 03 — Design (card LEFT, number RIGHT) --}}
            <div class="oj-row oj-row--left">
                <div class="oj-card">
                    <h3 class="oj-card-title">Design</h3>
                    <p class="oj-card-text">We turn approved designs into responsive, fast, and secure websites built
                        for performance and growth.</p>
                </div>
                <div class="oj-center">
                    <button class="oj-btn" aria-label="Step 03">03</button>
                </div>
                <div class="oj-empty"></div>
            </div>

            {{-- Step 04 — Development (number LEFT, card RIGHT) --}}
            <div class="oj-row oj-row--right">
                <div class="oj-empty"></div>
                <div class="oj-center">
                    <button class="oj-btn" aria-label="Step 04">04</button>
                </div>
                <div class="oj-card">
                    <h3 class="oj-card-title">Development</h3>
                    <p class="oj-card-text">Every website is reviewed, tested, and refined to make sure it works
                        smoothly across all devices.</p>
                </div>
            </div>

            {{-- Step 05 — Testing (card LEFT, number RIGHT) --}}
            <div class="oj-row oj-row--left">
                <div class="oj-card">
                    <h3 class="oj-card-title">Testing</h3>
                    <p class="oj-card-text">We launch your website with confidence and provide support to help your
                        brand grow stronger online.</p>
                </div>
                <div class="oj-center">
                    <button class="oj-btn" aria-label="Step 05">05</button>
                </div>
                <div class="oj-empty"></div>
            </div>

            {{-- Step 06 — Launch (number LEFT, card RIGHT) --}}
            <div class="oj-row oj-row--right">
                <div class="oj-empty"></div>
                <div class="oj-center">
                    <button class="oj-btn" aria-label="Step 06">06</button>
                </div>
                <div class="oj-card">
                    <h3 class="oj-card-title">Launch</h3>
                    <p class="oj-card-text">We launch your website with confidence and provide support to help your
                        brand grow stronger online.</p>
                </div>
            </div>

        </div>{{-- /.oj-timeline --}}
    </div>{{-- /.our-journey-inner --}}
</section>

<script>
    (function() {
        var rows = document.querySelectorAll('.oj-row');

        function setActive(row) {
            rows.forEach(function(r) {
                r.classList.remove('active');
                var btn = r.querySelector('.oj-btn');
                var card = r.querySelector('.oj-card');
                if (btn) btn.classList.remove('active');
                if (card) card.classList.remove('active');
            });

            row.classList.add('active');

            var btn = row.querySelector('.oj-btn');
            var card = row.querySelector('.oj-card');

            if (btn) {
                /* Force animation to re-trigger each time */
                btn.style.animation = 'none';
                btn.offsetWidth; /* reflow */
                btn.style.animation = '';
                btn.classList.add('active');
            }
            if (card) card.classList.add('active');
        }

        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) setActive(entry.target);
            });
        }, {
            rootMargin: '-35% 0px -35% 0px',
            threshold: 0
        });

        rows.forEach(function(row) {
            observer.observe(row);
        });

        if (rows.length) setActive(rows[0]);
    })();
</script>
