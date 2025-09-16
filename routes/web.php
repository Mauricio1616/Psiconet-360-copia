<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Feed;
use App\Livewire\AdminPanel;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');
    Route::get('/dashboard', function () {
        return redirect('/feed'); // o redirect('/')
    })->name('dashboard');
});


// Rutas protegidas por roles
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'role:estudiante'
])->group(function () {
    Route::get('/feed', Feed::class)->name('feed');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'role:administrador'
])->group(function () {
    Route::get('/admin', AdminPanel::class)->name('admin.panel');
});