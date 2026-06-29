<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/services', function () {
    return view('services');
});

Route::get('/our-work', function () {
    return view('our-work');
});

Route::get('/contact', function () {
    return view('contact');
});
Route::get('/website-Designs', function () {
    return view('website-Designs');
});
Route::get('/website-development', function () {
    return view('website-development');
});

Route::get('/package', function () {
    return view('package');
});
Route::get('/e-commerce', function () {
    return view('e-commerce');
});

Route::get('/logo-branding', function () {
    return view('logo-branding');
});

Route::get('/ui-ux-design', function () {
    return view('ui-ux-design');
});

Route::get('/content-writing', function () {
    return view('content-writing');
});

Route::get('/website-maintenance', function () {
    return view('website-maintenance');
});

Route::get('/website-redesign', function () {
    return view('website-redesign');
});

Route::get('/shopify-development', function () {
    return view('shopify-development');
});

Route::get('/landing-page-design', function () {
    return view('landing-page-design');
});

Route::get('/web-app-development', function () {
    return view('web-app-development');
});

Route::get('/social-media-creatives', function () {
    return view('social-media-creatives');
});

Route::get('/speed-optimization', function () {
    return view('speed-optimization');
});

Route::get('/seo-aeo', function () {
    return view('seo-aeo');
});