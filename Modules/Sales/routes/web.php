<?php

use Illuminate\Support\Facades\Route;
use Modules\Sales\Http\Controllers\TableAdministrationController;
use Modules\Sales\Http\Middleware\PosAccess;

Route::middleware(['auth.no-store', 'auth.access.web', 'can:sales.view', 'can:settings.update'])->group(function (): void {
    Route::get('admin/tables', [TableAdministrationController::class, 'index'])->name('admin.tables');
    Route::post('admin/tables/{id?}', [TableAdministrationController::class, 'save'])->whereUlid('id')->name('admin.table.save');
});

Route::view('pos', 'sales::pos')->middleware(['auth.no-store', 'auth.access.web', PosAccess::class])->name('sales.pos');
Route::view('admin/sales/reasons', 'sales::reasons')->middleware(['auth.no-store', 'auth.access.web', PosAccess::class, 'can:settings.update'])->name('sales.reasons');
