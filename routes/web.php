<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::livewire('prompt', 'pages::prompt.create');
Route::livewire('stream', 'pages::prompt.stream');

require __DIR__.'/settings.php';
