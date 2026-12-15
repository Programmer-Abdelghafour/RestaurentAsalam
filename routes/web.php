<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Site;
use Illuminate\Support\Facades\Route;

Route::get('/', Site\HomeController::class)->name('home');
Route::get('/menu', Site\MenuController::class)->name('menu');

Route::get('/reservation', [Site\ReservationController::class, 'create'])->name('reservation.create');
Route::post('/reservation', [Site\ReservationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('reservation.store');

Route::get('/contact', [Site\ContactController::class, 'show'])->name('contact');
Route::post('/contact', [Site\ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::post('/newsletter', [Site\NewsletterController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('newsletter.store');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('login');
    Route::post('/admin/login', [LoginController::class, 'store'])->name('login.store');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'can:access-admin'])
    ->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

        Route::resource('categories', Admin\CategoryController::class)->except('show');

        Route::patch('dishes/{dish}/toggle', [Admin\DishController::class, 'toggle'])->name('dishes.toggle');
        Route::resource('dishes', Admin\DishController::class)->except('show');

        Route::get('reservations', [Admin\ReservationController::class, 'index'])->name('reservations.index');
        Route::get('reservations/{reservation}', [Admin\ReservationController::class, 'show'])->name('reservations.show');
        Route::patch('reservations/{reservation}/status', [Admin\ReservationController::class, 'updateStatus'])->name('reservations.status');
        Route::delete('reservations/{reservation}', [Admin\ReservationController::class, 'destroy'])->name('reservations.destroy');

        Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
        Route::patch('messages/{message}/read', [Admin\MessageController::class, 'toggleRead'])->name('messages.toggle-read');
        Route::delete('messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('newsletter', [Admin\SubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('newsletter/export', [Admin\SubscriberController::class, 'export'])->name('subscribers.export');
        Route::delete('newsletter/{subscriber}', [Admin\SubscriberController::class, 'destroy'])->name('subscribers.destroy');

        Route::get('settings', [Admin\SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [Admin\SettingsController::class, 'update'])->name('settings.update');
    });
