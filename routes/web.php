<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ApplicationController;
use App\Livewire\Dashboard;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard',Dashboard::class)->name('dashboard');

    Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
    Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');

    Route::middleware(['role:manager'])->group(function () {
        Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
        Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
    });

    Route::middleware(['role:manager'])->group(function () {
        Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
        Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
    });

    // Applications
    Route::middleware(['role:student'])->group(function () {
        Route::get('/applications/create', [ApplicationController::class, 'create'])->name('applications.create');
    });

    Route::middleware(['role:manager'])->group(function () {
        Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    });
});