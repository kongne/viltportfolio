<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SkillController;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::resource('/skills', SkillController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('/projects', ProjectController::class)->only(['index', 'store', 'update', 'destroy']);
});

require __DIR__.'/settings.php';
