<?php

namespace App\Providers;

use App\Database\SqlServerConcurrencyErrorDetector;
use App\Database\SqlServerConnector;
use Illuminate\Contracts\Database\ConcurrencyErrorDetector;
use Illuminate\Foundation\Console\ServeCommand;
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

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Con recarga de .env, serve filtra las variables heredadas por el servidor PHP.
        if (PHP_OS_FAMILY === 'Windows' && $this->app->runningInConsole()) {
            ServeCommand::$passthroughVariables = array_values(array_unique([
                ...ServeCommand::$passthroughVariables, 'TEMP', 'TMP',
            ]));
        }
    }
}
