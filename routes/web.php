<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'pages.dashboard')->name('dashboard');
    Route::livewire('users', 'pages::users.index')->name('users.index');
});

require __DIR__.'/settings.php';
