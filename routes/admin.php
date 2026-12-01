<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', fn () => redirect()->route('login'))->name('login.redirect');

    Route::middleware(['auth', 'role:admin'])->group(function (): void {
        Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('home');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::get('/events/{event}', [EventController::class, 'show'])->whereNumber('event')->name('events.show');
    });
});

Route::prefix('preview/admin')->name('preview.admin.')->middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))->name('dashboard');
    Route::get('/events', fn (Request $request) => redirect()->route('admin.events.index', $request->only('status')))->name('events.index');
    Route::get('/events/{id}', fn (int $id) => redirect()->route('admin.events.show', ['event' => $id]))->whereNumber('id')->name('events.show');
});
