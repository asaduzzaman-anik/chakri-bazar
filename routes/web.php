<?php

use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('frontend.home');
});

// Job Listings
Route::get('/jobs', function () {
    return view('frontend.jobs.index');
});
