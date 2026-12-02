<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\MyEventController;
use App\Http\Controllers\SavedEventController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('events.index');
})->name('home');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/login', [LoginController::class, 'show'])
    ->name('login');

Route::middleware('guest')->group(function () {
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('register.store');

    Route::post('/login', [LoginController::class, 'authenticate'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
        ->name('password.request');

    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:3,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])
        ->middleware('throttle:5,1')
        ->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/events', [EventController::class, 'index'])
    ->name('events.index');

Route::get('/events/{event}', [EventController::class, 'show'])
    ->name('events.show');

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/profile', [AccountController::class, 'show'])
        ->name('profile.show');

    Route::get('/settings', [SettingsController::class, 'show'])
        ->name('settings.show');

    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])
        ->middleware('throttle:5,1')
        ->name('settings.password.update');

    Route::delete('/settings/account', [AccountController::class, 'destroy'])
        ->middleware('throttle:3,1')
        ->name('settings.account.destroy');

    // Event Saya
    Route::get('/event-saya', [MyEventController::class, 'index'])
        ->name('my-events.index');

    Route::get('/event-saya/create', [MyEventController::class, 'create'])
        ->name('my-events.create');

    Route::post('/event-saya', [MyEventController::class, 'store'])
        ->name('my-events.store');

    Route::get('/event-saya/{event}', [MyEventController::class, 'show'])
        ->whereNumber('event')
        ->name('my-events.show');

        // Event Tersimpan
    Route::get('/event-tersimpan', [SavedEventController::class, 'index'])
        ->name('saved-events');

    Route::post('/events/{event}/bookmark', [SavedEventController::class, 'store'])
        ->whereNumber('event')
        ->name('bookmarks.store');

    Route::delete('/events/{event}/bookmark', [SavedEventController::class, 'destroy'])
        ->whereNumber('event')
        ->name('bookmarks.destroy');

    Route::put('/events/{event}/bookmark/note', [SavedEventController::class, 'updateNote'])
        ->whereNumber('event')
        ->name('bookmarks.note.update');
});

require __DIR__.'/admin.php';
