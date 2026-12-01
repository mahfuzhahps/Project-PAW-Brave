<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\InspectionNoteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', fn () => redirect()->route('login'))->name('login.redirect');

    Route::middleware(['auth', 'role:admin'])->group(function (): void {
        Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('home');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::get('/events/{event}/edit', [EventController::class, 'edit'])->whereNumber('event')->name('events.edit');
        Route::get('/events/{event}', [EventController::class, 'show'])->whereNumber('event')->name('events.show');
        Route::put('/events/{event}', [EventController::class, 'update'])->whereNumber('event')->name('events.update');
        Route::delete('/events/{event}', [EventController::class, 'destroy'])->whereNumber('event')->name('events.destroy');
        Route::patch('/events/{event}/approve', [EventController::class, 'approve'])->whereNumber('event')->name('events.approve');
        Route::patch('/events/{event}/reject', [EventController::class, 'reject'])->whereNumber('event')->name('events.reject');
        Route::get('/events/{event}/note/create', [InspectionNoteController::class, 'create'])->whereNumber('event')->name('events.notes.create');
        Route::post('/events/{event}/note', [InspectionNoteController::class, 'store'])->whereNumber('event')->name('events.notes.store');
        Route::get('/events/{event}/note/edit', [InspectionNoteController::class, 'edit'])->whereNumber('event')->name('events.notes.edit');
        Route::put('/events/{event}/note', [InspectionNoteController::class, 'update'])->whereNumber('event')->name('events.notes.update');
        Route::delete('/events/{event}/note', [InspectionNoteController::class, 'destroy'])->whereNumber('event')->name('events.notes.destroy');
    });
});

Route::prefix('preview/admin')->name('preview.admin.')->middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))->name('dashboard');
    Route::get('/events', fn (Request $request) => redirect()->route('admin.events.index', $request->only('status')))->name('events.index');
    Route::get('/events/{id}', fn (int $id) => redirect()->route('admin.events.show', ['event' => $id]))->whereNumber('id')->name('events.show');
});
