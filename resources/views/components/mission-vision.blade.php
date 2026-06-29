{{-- ─── Mission & Vision Section ─── --}}
<section class="mv-section">
    <div class="mv-row">

        {{-- ── Our Mission Card ── --}}
        <div class="mv-card mv-card--mission">

            {{-- Icon circle sits ON the top border --}}
            <div class="mv-icon-wrap mv-icon-wrap--mission">
                <svg class="mv-eye-svg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g class="mv-eye-blink">
                        <path d="M1 12C1 12 5 4 12 4C19 4 23 12 23 12C23 12 19 20 12 20C5 20 1 12 1 12Z"
                            stroke="#048ef7" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="12" cy="12" r="3.5"
                            stroke="#048ef7" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle class="mv-eye-gaze" cx="12" cy="12" r="1.2" fill="#048ef7"/>
                    </g>
                </svg>
            </div>

            <h3 class="mv-title">Our Mission</h3>
            <p class="mv-text">
                To help businesses build a powerful digital presence through modern
                website design, smart development, creative branding, and reliable
                digital solutions. We create websites that look professional, work
                smoothly, build trust, and support business growth online.
            </p>
        </div>

        {{-- ── Our Vision Card ── --}}
        <div class="mv-card mv-card--vision">

            <div class="mv-icon-wrap mv-icon-wrap--vision">
                <svg class="mv-target-svg" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    {{-- Outer ring — pulses --}}
                    <circle class="mv-ring-outer" cx="24" cy="24" r="18" stroke="#111"
                        stroke-width="1.5" />
                    {{-- Middle ring --}}
                    <circle cx="24" cy="24" r="11" stroke="#111" stroke-width="1.5" />
                    {{-- Centre dot — counter-pulses --}}
                    <circle class="mv-ring-dot" cx="24" cy="24" r="3.5" fill="#111" />
                    {{-- Arrow — orbits (CSS rotation around SVG centre 24,24) --}}
                    <g class="mv-arrow-orbit">
                        <line x1="35" y1="13" x2="28" y2="20" stroke="#111"
                            stroke-width="1.8" stroke-linecap="round" />
                        <polyline points="30,13 35,13 35,18" stroke="#111" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" fill="none" />
                    </g>
                </svg>
            </div>

            <h3 class="mv-title">Our Vision</h3>
            <p class="mv-text">
                To become a trusted digital partner for brands that want to grow online
                with modern websites, clear strategy, and high-quality digital
                experiences. Our goal is to help businesses stand out, connect with
                customers, and achieve long-term success.
            </p>
        </div>

    </div>
</section>
