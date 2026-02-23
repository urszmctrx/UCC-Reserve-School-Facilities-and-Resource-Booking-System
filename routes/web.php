<?php

use Illuminate\Support\Facades\Route;

// Landing Page (Login)
Route::get('/', function () {
    return view('login');
})->name('login');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Facilities Page
Route::get('/facilities', function () {
    return view('facilities');
})->name('facilities');

// Book Resource Page
Route::get('/book-resource', function () {
    return view('bookresource');
})->name('bookresource');

// My Bookings Page
Route::get('/my-bookings', function () {
    return view('mybookings');
})->name('my_booking');

// Reports Page
Route::get('/reports', function () {
    return view('report');
})->name('reports');
