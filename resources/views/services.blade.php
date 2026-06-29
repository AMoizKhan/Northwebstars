<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services — NorthStar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/icons.png') }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>

<body>

    <x-announcement-bar />
    <x-about-header />
    <x-service-hero />
    <x-service-client />
    <x-services-section-services />
    <x-service-banner />
    <x-portfolio-section />
    <x-services-plan />
    <x-build-method />
    <x-discuss-banner />
    <x-reviews />
    <x-service-faq />
   
    {{-- <x-stats-section /> --}}
    <x-footer />

</body>

</html>

