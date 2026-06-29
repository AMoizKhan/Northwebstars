{{-- ═══════════════════════════════════════════
     CONTACT PAGE SECTION
═══════════════════════════════════════════ --}}
<section class="contact-page">

    {{-- CENTERED HEADING — full width, above everything --}}
    <div class="contact-heading-wrap">
        <h1 class="contact-heading">Get  in <span class="contact-heading-blue">Touch</span> </h1>
        <p class="contact-subtext">Share your project details and our team will get back to you shortly.</p>
    </div>

    {{-- TWO-COLUMN: Form + Card --}}
    <div class="contact-page-inner">

        {{-- LEFT: Form --}}
        <div class="contact-form-side">

            <form class="contact-form" id="contactForm" action="#" method="POST">
                @csrf

                <div class="contact-form-row">
                    <input type="text"  name="full_name" id="cf_name"    placeholder="Full Name"  class="contact-input" required pattern="[A-Za-z\s]+" oninput="this.value=this.value.replace(/[^A-Za-z\s]/g,'')">
                    <input type="email" name="email"     id="cf_email"   placeholder="Email"       class="contact-input" required>
                </div>

                <div class="contact-form-row">
                    <input type="tel"   name="phone"     id="cf_phone"   placeholder="Phone Number" class="contact-input" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                    <select name="service" id="cf_service" class="contact-input contact-select">
                        <option value="" disabled selected>Select Your Service</option>
                        <option value="content-writing">Content Writing</option>
                        <option value="e-commerce">E-Commerce Website</option>
                        <option value="landing-page-design">Landing Page Design</option>
                        <option value="logo-branding">Logo & Branding</option>
                        <option value="seo-aeo">SEO / AEO</option>
                        <option value="shopify-development">Shopify Development</option>
                        <option value="social-media-creatives">Social Media Creatives</option>
                        <option value="speed-optimization">Speed Optimization</option>
                        <option value="ui-ux-design">UI/UX Design</option>
                        <option value="web-app-development">Web App Development</option>
                        <option value="website-designs">Website Design</option>
                        <option value="website-development">Website Development</option>
                        <option value="website-maintenance">Website Maintenance</option>
                        <option value="website-redesign">Website Redesign</option>
                    </select>
                </div>

                <div class="contact-form-row">
                    <textarea name="message" id="cf_message" placeholder="Tell us about your project..." class="contact-textarea" rows="5"></textarea>
                </div>

                <div class="contact-checkbox-row">
                    <label class="contact-checkbox-label">
                        <input type="checkbox" name="consent" required>
                        <span class="contact-checkbox-text">
                            I agree to receive SMS and email updates and accept the
                            <a href="#" class="contact-link">Privacy Policy</a> and
                            <a href="#" class="contact-link">Terms &amp; Conditions</a>.
                            Reply STOP to opt out.
                        </span>
                    </label>
                </div>

                <div class="contact-submit-wrap">
                    <button type="submit" class="contact-send-btn">Send Message</button>
                </div>

            </form>
        </div>

        {{-- RIGHT: Have Questions Card --}}
        <div class="contact-info-side">
            <div class="contact-info-card">

                <h2 class="contact-info-title">HAVE QUESTIONS?</h2>
                <p class="contact-info-desc">
                    Have questions about our website packages, services, or project process?
                    We're here to help.
                </p>

                <ul class="contact-info-list">

                    <li class="contact-info-item">
                        <div class="contact-info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24 11.47 11.47 0 003.58.57 1 1 0 011 1V20a1 1 0 01-1 1C10.57 21 3 13.43 3 4a1 1 0 011-1h3.5a1 1 0 011 1 11.47 11.47 0 00.57 3.58 1 1 0 01-.25 1.01l-2.2 2.2z"/>
                            </svg>
                        </div>
                        <div class="contact-info-text">
                            <span class="contact-info-label">For Sales:</span>
                            <span class="contact-info-value">+1 (832) 318-0520</span>
                        </div>
                    </li>

                    <li class="contact-info-item">
                        <div class="contact-info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24 11.47 11.47 0 003.58.57 1 1 0 011 1V20a1 1 0 01-1 1C10.57 21 3 13.43 3 4a1 1 0 011-1h3.5a1 1 0 011 1 11.47 11.47 0 00.57 3.58 1 1 0 01-.25 1.01l-2.2 2.2z"/>
                            </svg>
                        </div>
                        <div class="contact-info-text">
                            <span class="contact-info-label">For Support:</span>
                            <span class="contact-info-value">+1 (832) 318-0520</span>
                        </div>
                    </li>

                    <li class="contact-info-item">
                        <div class="contact-info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                            </svg>
                        </div>
                        <div class="contact-info-text">
                            <span class="contact-info-label">Email Address:</span>
                            <span class="contact-info-value">info@northstarweblabs.com</span>
                        </div>
                    </li>

                    <li class="contact-info-item">
                        <div class="contact-info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1112 6a2.5 2.5 0 010 5.5z"/>
                            </svg>
                        </div>
                        <div class="contact-info-text">
                            <span class="contact-info-label">Address:</span>
                            <span class="contact-info-value">2626 Cole Avenue, Suite 300, Dallas, TX, United States, Texas</span>
                        </div>
                    </li>

                </ul>

                {{-- Badges box --}}
                <div class="contact-badges-row">
                    <div class="contact-badges-track">
                        {{-- Set 1 --}}
                        <div class="contact-badge-item"><img src="{{ asset('images/clutch.png') }}" alt="Clutch"></div>
                        <div class="contact-badge-item"><img src="{{ asset('images/agency-spotifer.png') }}" alt="Agency Spotter"></div>
                        <div class="contact-badge-item"><img src="{{ asset('images/top-design.png') }}" alt="UpCity"></div>
                        <div class="contact-badge-item"><img src="{{ asset('images/goodfirmsslider.png') }}" alt="GoodFirms"></div>
                        <div class="contact-badge-item"><img src="{{ asset('images/web-design agency.png') }}" alt="Web Design Agency"></div>
                        {{-- Set 2 (duplicate for seamless loop) --}}
                        <div class="contact-badge-item"><img src="{{ asset('images/clutch.png') }}" alt="Clutch"></div>
                        <div class="contact-badge-item"><img src="{{ asset('images/agency-spotifer.png') }}" alt="Agency Spotter"></div>
                        <div class="contact-badge-item"><img src="{{ asset('images/top-design.png') }}" alt="UpCity"></div>
                        <div class="contact-badge-item"><img src="{{ asset('images/goodfirmsslider.png') }}" alt="GoodFirms"></div>
                        <div class="contact-badge-item"><img src="{{ asset('images/web-design agency.png') }}" alt="Web Design Agency"></div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

{{-- Toast Notification --}}
<div class="toast" id="contactToast" role="status" aria-live="polite">
    <div class="toast-icon">
        <svg viewBox="0 0 12 12" xmlns="http://www.w3.org/2000/svg">
            <polyline points="1.5,6 4.5,9 10.5,3" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
        </svg>
    </div>
    Message sent successfully!
</div>

<script>
(function () {
    var form  = document.getElementById('contactForm');
    var toast = document.getElementById('contactToast');
    var timer = null;

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var entry = {
            name:      document.getElementById('cf_name').value.trim(),
            email:     document.getElementById('cf_email').value.trim(),
            phone:     document.getElementById('cf_phone').value.trim(),
            service:   document.getElementById('cf_service').value,
            message:   document.getElementById('cf_message').value.trim(),
            submittedAt: new Date().toISOString()
        };

        var existing = JSON.parse(localStorage.getItem('contactMessages') || '[]');
        existing.push(entry);
        localStorage.setItem('contactMessages', JSON.stringify(existing));

        form.reset();

        clearTimeout(timer);
        toast.classList.add('toast--show');
        timer = setTimeout(function () {
            toast.classList.remove('toast--show');
        }, 3500);
    });
})();
</script>
