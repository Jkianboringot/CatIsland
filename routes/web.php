<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ApplicationController;
use App\Livewire\Dashboard;
use App\Livewire\RoomCreateForm;
use App\Livewire\RoomEditForm;
use App\Livewire\RoomList;
use App\Livewire\RoomShow;
use App\Livewire\StudentCreateForm;
use App\Livewire\StudentEditForm;
use App\Livewire\StudentList;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    Route::get('/rooms', RoomList::class)->name('rooms.index');
    Route::get('/rooms/{room}', RoomShow::class)->name('rooms.show');

    Route::middleware(['role:manager'])->group(function () {
        Route::get('/rooms/create', RoomCreateForm::class)->name('rooms.create');
        Route::get('/rooms/{room}/edit', RoomEditForm::class)->name('rooms.edit');
    });

    Route::middleware(['role:manager'])->group(function () {
        Route::get('/students', StudentList::class)->name('students.index');
        Route::get('/students/create', StudentCreateForm::class)->name('students.create');
        Route::get('/students/{student}/edit', StudentEditForm::class)->name('students.edit');
    });

    // Applications
    Route::middleware(['role:student'])->group(function () {
        Route::get('/applications/create', [ApplicationController::class, 'create'])->name('applications.create');
    });

    Route::middleware(['role:manager'])->group(function () {
        Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    });
});
