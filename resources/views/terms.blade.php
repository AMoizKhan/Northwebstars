<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms And Conditions — NorthStar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/icons.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    <style>
        .terms-page {
            background-color: #000;
            color: #fff;
            min-height: 100vh;
            padding: 80px 20px;
        }
        .terms-container {
            max-width: 900px;
            margin: 0 auto;
        }
        .terms-page h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 12px;
            color: #fff;
        }
        .terms-page .terms-updated {
            color: #aaa;
            font-size: 0.9rem;
            margin-bottom: 48px;
        }
        .terms-page h2 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-top: 40px;
            margin-bottom: 12px;
            color: #fff;
        }
        .terms-page p,
        .terms-page ul {
            font-size: 0.95rem;
            line-height: 1.8;
            color: #ccc;
        }
        .terms-page ul {
            padding-left: 20px;
        }
        .terms-page ul li {
            margin-bottom: 8px;
        }
        .terms-page a {
            color: #fff;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <x-announcement-bar />
    <x-header />

    <section class="terms-page">
        <div class="terms-container">
            <h1>Terms And Conditions</h1>
            <p class="terms-updated">Last updated: June 2024</p>

            <p>Welcome to NorthStar WebLabs. By accessing or using our website and services, you agree to be bound by these Terms and Conditions. Please read them carefully before proceeding.</p>

            <h2>1. Acceptance of Terms</h2>
            <p>By accessing our website or engaging our services, you confirm that you have read, understood, and agree to be bound by these Terms and Conditions and our Privacy Policy. If you do not agree, please discontinue use of our services immediately.</p>

            <h2>2. Services</h2>
            <p>NorthStar WebLabs provides web design, web development, e-commerce solutions, mobile application development, video animation, graphic design, social media management, and SEO services. The scope of each project is defined in a separate Statement of Work or project agreement signed by both parties.</p>

            <h2>3. Payment Terms</h2>
            <ul>
                <li>A non-refundable deposit (typically 50%) is required before project work begins.</li>
                <li>The remaining balance is due upon project completion and before final delivery.</li>
                <li>Late payments may incur a fee of 1.5% per month on the outstanding balance.</li>
                <li>All prices are listed in USD unless otherwise stated.</li>
            </ul>

            <h2>4. Revisions and Changes</h2>
            <p>Each project package includes a defined number of revision rounds as specified in the project agreement. Additional revisions beyond the agreed scope will be billed at our standard hourly rate. Major scope changes require a revised quote and written approval.</p>

            <h2>5. Intellectual Property</h2>
            <p>Upon receipt of full payment, all custom design and development work created for you becomes your property. We retain the right to showcase the completed work in our portfolio unless you request otherwise in writing. Third-party assets (stock photos, fonts, plugins) remain subject to their respective licenses.</p>

            <h2>6. Client Responsibilities</h2>
            <ul>
                <li>Provide accurate content, materials, and feedback in a timely manner.</li>
                <li>Ensure you own or have rights to any content you supply to us.</li>
                <li>Designate a primary contact for project communication.</li>
            </ul>

            <h2>7. Confidentiality</h2>
            <p>Both parties agree to keep confidential any proprietary information shared during the course of the project and not to disclose it to third parties without prior written consent.</p>

            <h2>8. Limitation of Liability</h2>
            <p>NorthStar WebLabs shall not be liable for any indirect, incidental, or consequential damages arising from the use or inability to use our services. Our total liability shall not exceed the total fees paid by the client for the specific project giving rise to the claim.</p>

            <h2>9. Termination</h2>
            <p>Either party may terminate the project agreement with 14 days' written notice. In the event of termination, the client is responsible for payment of all work completed up to the termination date. The deposit is non-refundable.</p>

            <h2>10. Governing Law</h2>
            <p>These Terms and Conditions are governed by the laws of the State of Florida, United States. Any disputes shall be resolved in the courts of Tampa, Florida.</p>

            <h2>11. Changes to These Terms</h2>
            <p>We reserve the right to update these Terms and Conditions at any time. Changes will be posted on this page with an updated revision date. Continued use of our services after changes constitutes acceptance of the new terms.</p>

            <h2>12. Contact Us</h2>
            <p>If you have any questions about these Terms and Conditions, please contact us at <a href="/contact">our contact page</a>.</p>
        </div>
    </section>

    <x-footer />

</body>
</html>

