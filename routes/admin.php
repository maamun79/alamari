<?php

use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'form'])->name('login')->middleware('guest');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware(['guest', 'throttle:6,1']);
    Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('slides', Admin\SlideController::class)->except('show');
        Route::resource('heroes', Admin\PageHeroController::class)->only(['index', 'edit', 'update']);
        Route::resource('services', Admin\ServiceController::class)->except('show');
        Route::resource('manpower', Admin\ManpowerController::class)->except('show')->parameters(['manpower' => 'item']);
        Route::resource('clients', Admin\ClientController::class)->except('show');
        Route::resource('features', Admin\FeatureController::class)->except('show');

        Route::get('branding', [Admin\SettingsController::class, 'branding'])->name('branding');
        Route::get('company', [Admin\SettingsController::class, 'company'])->name('company');
        Route::get('content', [Admin\SettingsController::class, 'content'])->name('content');
        Route::put('settings', [Admin\SettingsController::class, 'save'])->name('settings.save');

        Route::get('inquiries', [Admin\InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('inquiries/{inquiry}', [Admin\InquiryController::class, 'show'])->name('inquiries.show');
        Route::delete('inquiries/{inquiry}', [Admin\InquiryController::class, 'destroy'])->name('inquiries.destroy');

        Route::get('account', [Admin\AuthController::class, 'account'])->name('account');
        Route::put('account', [Admin\AuthController::class, 'updateAccount'])->name('account.update');
    });
});

// Laravel's auth middleware sends guests to the route named "login".
Route::redirect('/login', '/admin/login')->name('login');
