<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Auth\Access\Gate as AccessGate;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Gate;
use Modules\Reports\Domain\ReportDefinition;
use Modules\Reports\Http\ReportNavigation;
use Modules\Users\Infrastructure\Persistence\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\UI05\ReportFixture;
use Tests\TestCase;

class ReportGroupsTest extends TestCase
{
    public static function reportCases(): array
    {
        $groups = [
            'summary' => ['summary', []],
            'sales' => ['sales', ['sales' => 'Ventas', 'products' => 'Productos más vendidos', 'payments' => 'Métodos de pago']],
            'cash' => ['cash-movements', ['cash-movements' => 'Movimientos de efectivo', 'cash-sessions' => 'Sesiones de caja', 'cash-reconciliations' => 'Arqueos y cierres', 'discounts' => 'Descuentos', 'corrections' => 'Correcciones']],
        ];
        $cases = [];
        foreach ($groups as $group => [$entry, $tabs]) {
            foreach (array_keys($tabs ?: [$entry => 'Resumen']) as $report) {
                $cases[$report] = [$report, $group, $tabs];
            }
        }

        return $cases;
    }

    #[DataProvider('reportCases')]
    public function test_only_the_groups_tabs_appear_with_active_state_and_preserved_period(string $report, string $group, array $tabs): void
    {
        $user = new User;
        $this->actingAs($user, 'web');
        Gate::swap(new AccessGate($this->app, fn () => $user));
        Gate::before(fn ($user, string $ability) => $ability === 'reports.view');
        $route = (new Route('GET', 'reports/{report}', fn () => null))->name('reports.show');
        $route->bind(Request::create('/reports/'.$report));
        request()->setRouteResolver(fn () => $route);
        $data = ReportFixture::make($report);
        $html = view('reports::index', ['data' => $data, 'reportNames' => ReportDefinition::NAMES])->render();
        $dom = new DOMDocument;
        @$dom->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $xpath = new DOMXPath($dom);
        $links = $xpath->query('//nav[contains(@class,"ui-report-tabs")]//a');
        $this->assertSame(count($tabs), $links->length);
        foreach ($links as $index => $link) {
            $key = array_keys($tabs)[$index];
            $this->assertSame($tabs[$key], trim($link->textContent));
            $this->assertSame(route('reports.show', ['report' => $key, 'range' => 'custom', 'from' => $data->filters['from'], 'until' => $data->filters['until']]), $link->getAttribute('href'));
            $this->assertSame($key === $report ? 'page' : '', $link->getAttribute('aria-current'));
        }
        $menu = $xpath->query('//nav[@aria-label="Reportes"]//a');
        $this->assertCount(3, $menu);
        $this->assertSame(['Resumen', 'Ventas', 'Caja'], array_map(fn ($node) => $node->getAttribute('aria-label'), iterator_to_array($menu)));
        $active = $xpath->query('//nav[@aria-label="Reportes"]//a[@aria-current="page"]');
        $this->assertCount(1, $active);
        $this->assertSame(['summary' => 'Resumen', 'sales' => 'Ventas', 'cash' => 'Caja'][$group], $active->item(0)->getAttribute('aria-label'));
        $this->assertSame(ReportNavigation::group($report), $group);
        $this->assertStringNotContainsString('Exportar PDF', $html);
    }

    public function test_groups_include_all_nine_existing_reports_exactly_once(): void
    {
        $reports = array_merge(...array_values(array_map(fn ($group) => array_keys($group['reports']), ReportNavigation::GROUPS)));
        $this->assertCount(9, $reports);
        $this->assertSame(array_keys(ReportDefinition::NAMES), $reports);
        $this->assertSame($reports, array_values(array_unique($reports)));
    }

    public function test_report_submenus_are_hidden_without_view_permission(): void
    {
        Gate::swap(new AccessGate($this->app, fn () => new User));
        Gate::before(fn () => false);
        $this->assertSame('', trim(view('reports::navigation')->render()));
    }
}
