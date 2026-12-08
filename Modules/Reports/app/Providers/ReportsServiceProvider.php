<?php

namespace Modules\Reports\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\Contracts\ReportFilterOptions;
use Modules\Reports\Application\QueryOperationalReports;
use Modules\Reports\Application\ReportFilterChoices;
use Modules\Reports\Contracts\OperationalReports;
use Nwidart\Modules\Support\ModuleServiceProvider;

class ReportsServiceProvider extends ModuleServiceProvider
{
    public function register(): void
    {
        parent::register();
        $this->app->bind(OperationalReports::class, QueryOperationalReports::class);
        $this->app->bind(ReportFilterChoices::class, fn ($app) => new ReportFilterChoices(
            $app->make(QueryOperationalReports::class), $app->tagged(ReportFilterOptions::class)));
    }

    protected string $name = 'Reports';

    protected string $nameLower = 'reports';

    /** @var array<class-string<ServiceProvider>> */
    protected array $providers = [
        RouteServiceProvider::class,
    ];
}
