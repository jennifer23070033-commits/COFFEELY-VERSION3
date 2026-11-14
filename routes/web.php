<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'menu-coffeely')->name('home');

Route::livewire('/cafeteria/admin', 'admin-cafeteria')
    ->middleware(['auth'])
    ->name('cafeteria.admin');

require __DIR__.'/auth.php';
