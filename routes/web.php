<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Models\Todo;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard', [
        'todos' => Todo::with(['project', 'user'])->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::resource('todos', TodoController::class)
    ->middleware(['auth', 'verified']);
require __DIR__.'/settings.php';
