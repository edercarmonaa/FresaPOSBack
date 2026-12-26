<?php

namespace App\Providers;

use App\Database\SqlServerConcurrencyErrorDetector;
use App\Database\SqlServerConnector;
use Illuminate\Contracts\Database\ConcurrencyErrorDetector;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('db.connector.sqlsrv', SqlServerConnector::class);
        $this->app->singleton(ConcurrencyErrorDetector::class, SqlServerConcurrencyErrorDetector::class);
    }
}
