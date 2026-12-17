<?php

use Illuminate\Support\Facades\Route;
use Modules\Audit\Http\ActivityController;

Route::get('admin/activity', ActivityController::class)->middleware(['auth.no-store', 'auth.access.web', 'can:audit.view'])->name('audit.activity');
