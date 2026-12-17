<?php

use Illuminate\Support\Facades\Route;
use Modules\Users\Http\AdministrationController;

Route::middleware(['auth.no-store', 'auth.access.web'])->prefix('admin')->name('admin.')->controller(AdministrationController::class)->group(function (): void {
    Route::middleware('can:users.view')->group(function (): void {
        Route::get('users', 'index')->name('users');
        Route::get('users/{id}', 'show')->whereUlid('id')->name('user');
        Route::post('users', 'create')->middleware('can:users.create')->name('create');
        Route::post('users/{id}/{action}', 'change')->whereUlid('id')->whereIn('action', ['profile', 'status', 'assign', 'remove', 'password'])->name('change');
    });
    Route::get('roles', 'roles')->middleware('can:roles.view')->name('roles');
    Route::post('roles/{role}', 'save')->middleware(['can:roles.view', 'can:roles.permissions.manage'])->name('save');
});
