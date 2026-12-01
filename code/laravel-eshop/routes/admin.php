<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Volt::route('/', 'pages.admin.dashboard')->name('dashboard');
    Volt::route('categories', 'pages.admin.categories.index')->name('categories.index');
    Volt::route('products', 'pages.admin.products.index')->name('products.index');
});
