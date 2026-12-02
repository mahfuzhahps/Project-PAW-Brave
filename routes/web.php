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
    return view('welcome');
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

    Route::delete('/settings/account', [SettingsController::class, 'destroy'])
        ->middleware('throttle:3,1')
        ->name('settings.account.destroy');

    Route::get('/event-saya', [MyEventController::class, 'index'])
        ->name('my-events.index');

    Route::get('/event-saya/create', [MyEventController::class, 'create'])
        ->name('my-events.create');

    Route::post('/event-saya', [MyEventController::class, 'store'])
        ->name('my-events.store');

    Route::get('/event-saya/{event}', [MyEventController::class, 'show'])
        ->whereNumber('event')
        ->name('my-events.show');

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
