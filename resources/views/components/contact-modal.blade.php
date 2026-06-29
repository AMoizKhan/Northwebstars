{{-- ═══════════════════════════════════════════
     CONTACT POPUP MODAL
     Triggered by any a[href="/contact"] click
═══════════════════════════════════════════ --}}

<div id="contactModal" class="cmodal-overlay" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Contact Us">

    <div class="cmodal-panel">

        {{-- Close button --}}
        <button class="cmodal-close" id="cmodalClose" aria-label="Close">&times;</button>

        {{-- Website preview strip --}}
        <div class="cmodal-preview">
            <img src="{{ asset('images/home2.png') }}" alt="NorthStar Website Preview" class="cmodal-preview-img">
        </div>

        {{-- Form --}}
        <form class="cmodal-form" id="cmodalForm" novalidate>
            @csrf

            <div class="cmodal-row">
                <input
                    type="text"
                    name="full_name"
                    id="cm_name"
                    placeholder="Full Name"
                    class="cmodal-input"
                    required
                    oninput="this.value=this.value.replace(/[^A-Za-z\s]/g,'')"
                >
                <input
                    type="email"
                    name="email"
                    id="cm_email"
                    placeholder="Email"
                    class="cmodal-input"
                    required
                >
            </div>

            <div class="cmodal-row">
                <input
                    type="tel"
                    name="phone"
                    id="cm_phone"
                    placeholder="Phone Number"
                    class="cmodal-input"
                    inputmode="numeric"
                    oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                >
                <select name="service" id="cm_service" class="cmodal-input cmodal-select">
                    <option value="" disabled selected>Select Your Service</option>
                    <option value="content-writing">Content Writing</option>
                    <option value="e-commerce">E-Commerce Website</option>
                    <option value="landing-page-design">Landing Page Design</option>
                    <option value="logo-branding">Logo &amp; Branding</option>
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

            <div class="cmodal-row cmodal-row--full">
                <textarea
                    name="message"
                    id="cm_message"
                    placeholder="Tell us about your project..."
                    class="cmodal-textarea"
                    rows="4"
                ></textarea>
            </div>

            <button type="submit" class="cmodal-submit">Send Message</button>

        </form>

    </div>
</div>

{{-- Toast --}}
<div class="cmodal-toast" id="cmodalToast">
    <svg viewBox="0 0 12 12" width="16" height="16">
        <polyline points="1.5,6 4.5,9 10.5,3" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
    </svg>
    Message sent successfully!
</div>



<script>
(function () {
    var overlay  = document.getElementById('contactModal');
    var closeBtn = document.getElementById('cmodalClose');
    var form     = document.getElementById('cmodalForm');
    var toast    = document.getElementById('cmodalToast');
    var toastTimer;

    function openModal() {
        overlay.classList.add('is-open');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    /* Close on backdrop click */
    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) closeModal();
    });

    /* Close button */
    closeBtn.addEventListener('click', closeModal);

    /* Escape key */
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeModal();
    });

    /* Form submit → save to localStorage + toast */
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var entry = {
            name:        document.getElementById('cm_name').value.trim(),
            email:       document.getElementById('cm_email').value.trim(),
            phone:       document.getElementById('cm_phone').value.trim(),
            service:     document.getElementById('cm_service').value,
            message:     document.getElementById('cm_message').value.trim(),
            submittedAt: new Date().toISOString()
        };

        var existing = JSON.parse(localStorage.getItem('contactMessages') || '[]');
        existing.push(entry);
        localStorage.setItem('contactMessages', JSON.stringify(existing));

        form.reset();
        closeModal();

        clearTimeout(toastTimer);
        toast.classList.add('show');
        toastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 3500);
    });

    /* Open modal for specific button text labels only */
    var MODAL_TRIGGERS = [
        'start your project',
        'get started',
        'chat now',
        'get free consultation'
    ];

    function wireButtons() {
        document.querySelectorAll('a, button').forEach(function (el) {
            if (el.dataset.modalWired) return;
            var text = el.textContent.trim().toLowerCase();
            if (MODAL_TRIGGERS.indexOf(text) !== -1) {
                el.dataset.modalWired = '1';
                el.addEventListener('click', function (e) {
                    e.preventDefault();
                    openModal();
                });
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', wireButtons);
    } else {
        wireButtons();
    }

    /* Expose globally so any element can call openContactModal() */
    window.openContactModal = openModal;
    window.closeContactModal = closeModal;
})();
</script>
