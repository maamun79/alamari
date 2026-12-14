<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/services', 'services')->name('services');
    Route::get('/services/{service}', 'service')->name('service');
    Route::get('/manpower', 'manpower')->name('manpower');
    Route::get('/clients', 'clients')->name('clients');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'send')->middleware('throttle:5,1')->name('contact.send');
});

require __DIR__.'/admin.php';
