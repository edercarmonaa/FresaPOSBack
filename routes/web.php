<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('auth.account'))
    ->middleware(['auth.no-store', 'auth.access.web']);
