<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('items', 'pages::items.index')->name('items.index');
    Route::livewire('items/create', 'pages::items.create')->name('items.create');
    Route::livewire('items/{item}', 'pages::items.show')->name('items.show');
    Route::livewire('items/{item}/edit', 'pages::items.edit')->name('items.edit');
});

require __DIR__.'/settings.php';
