<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/offerings', function () {
    return view('offerings');
});

Route::get('/invest', function () {
    return view('invest');
});

Route::get('/resources', function () {
    return view('resources');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/faqs', function () {
    return view('faqs');
});

Route::get('/glossary', function () {
    return view('glossary');
});

Route::get('/about/member-testimonials', function () {
    return view('testimonials');
});

Route::get('/legal/terms', function () {
    return view('legal.terms');
});

Route::get('/legal/disclosures', function () {
    return view('legal.disclosures');
});

Route::get('/legal/privacy-policy', function () {
    return view('legal.privacy');
});

Route::get('/sign-in', function () {
    return view('auth.sign-in');
})->name('login');

Route::get('/sign-up', function () {
    return view('auth.sign-up');
})->name('register');
