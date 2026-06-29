<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NorthStar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/icons.png') }}">
    <!-- Montserrat Font -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,600&display=swap" rel="stylesheet">

    <!-- Separate CSS File -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body>

    <!-- Reusable Announcement Bar Component -->
    <x-announcement-bar />
    <x-header />
    <x-home-hero />
    <x-stats-section />
    <x-marquee-strip />
    <x-portfolio-section />
    <x-services-section />
    <x-case-studies />
    <x-trust-badges />
    <x-pricing />
    <x-reviews />
    <x-faq />
    <x-footer />
    <x-contact-modal />

</body>
</html>