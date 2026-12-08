<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Auth\Access\Gate as AccessGate;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Modules\Reports\Application\ReportPresentation;
use Modules\Reports\Domain\ReportDefinition;
use Modules\Users\Infrastructure\Persistence\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\ReportsRedesign\ReportFixture;
use Tests\Support\CommercialReportContract;
use Tests\Support\ReportRedesignContract;
use Tests\TestCase;

class ReportDashboardTest extends TestCase
{
    public static function reports(): array
    {
        $cases = [];
        foreach (array_keys(ReportDefinition::NAMES) as $report) {
            foreach (['list', 'empty', 'active', 'middle', 'last', 'preset', 'pdf-limit', 'pdf-overflow', 'xlsx-limit', 'xlsx-overflow'] as $state) {
                foreach ([true, false] as $export) {
                    $cases[$report.' '.$state.' '.(int) $export] = [$report, $state, $export];
                }
            }
        }

        return $cases;
    }

    #[DataProvider('reports')]
    public function test_controls_values_metrics_tables_links_and_export_limits_match_before_redesign(string $report, string $state, bool $export): void
    {
        Gate::swap(new AccessGate($this->app, fn () => new User));
        Gate::before(fn ($user, string $ability) => $ability === 'reports.export' && $export);
        $values = ['data' => ReportFixture::make($report, $state), 'filterOptions' => ReportFixture::choices()];
        $before = Blade::render(file_get_contents(base_path('tests/Fixtures/ReportsRedesign/index-before.blade.php')), $values);
        $after = view('reports::index', $values)->render();
        $this->assertSame(CommercialReportContract::from($before), CommercialReportContract::from($after));
        $this->assertStringNotContainsString('<script>alert(', $after);
    }

    public function test_all_nineteen_metrics_are_present_once_with_original_values_and_labels(): void
    {
        $data = ReportFixture::make();
        $dom = $this->dom(view('reports::index', compact('data'))->render());
        $this->assertSame(19, $dom->query('//*[@data-report-metric]')->length);
        $this->assertSame(0, $dom->query('//dl[contains(@class,"report-metric-list")]/div/*[not(self::dt or self::dd)]')->length);
        foreach ($data->totals as $key => $value) {
            $node = $dom->query('//*[@data-report-metric="'.$key.'"]');
            $this->assertSame(1, $node->length, $key);
            $this->assertSame(ReportPresentation::METRICS[$key], trim($dom->query('.//dt', $node->item(0))->item(0)->textContent));
            $this->assertSame(ReportPresentation::metric($value), ltrim(trim($dom->query('.//span[@class="report-metric-value"]', $node->item(0))->item(0)->textContent), '$'));
        }
        $this->assertSame(4, $dom->query('//section[@aria-label="Indicadores principales del conjunto filtrado"]//*[@data-report-metric]')->length);
    }

    public function test_active_advanced_values_expand_panel_and_table_page_size_keeps_form_owner(): void
    {
        $data = ReportFixture::make('summary', 'active');
        $html = view('reports::index', ['data' => $data, 'filterOptions' => ReportFixture::choices()])->render();
        $dom = $this->dom($html);
        $this->assertSame(1, $dom->query('//details[@data-report-advanced and @open]')->length);
        $this->assertSame(1, $dom->query('//select[@name="per_page" and @form="report-filters"]')->length);
        $this->assertSame(1, $dom->query('//form[@id="report-filters" and @method="get"]')->length);
        foreach (['Ana Carmona', 'Fresas con crema', 'Postres'] as $name) {
            $this->assertStringContainsString($name, $dom->query('//ul[@aria-label="Filtros activos"]')->item(0)->textContent);
        }
    }

    public function test_zero_unavailable_and_signed_differences_keep_distinct_meaning(): void
    {
        foreach (['zero', 'empty', 'unavailable', 'positive', 'list'] as $state) {
            $data = ReportFixture::make('summary', $state);
            $html = view('reports::index', compact('data'))->render();
            if ($state === 'zero') {
                $this->assertStringContainsString('$0.00', $html);
                $this->assertSame(1, $this->dom($html)->query('//*[contains(@class,"report-chart-column")]')->length);
            } elseif ($state === 'empty' || $state === 'unavailable') {
                $this->assertStringContainsString('No disponible', $html);
                $this->assertSame(0, $this->dom($html)->query('//*[contains(@class,"report-chart-column")]')->length);
            } else {
                $this->assertStringContainsString($state === 'positive' ? 'Sobrante · Requiere revisión' : 'Faltante · Requiere revisión', $html);
                $this->assertStringContainsString($state === 'positive' ? '25.00' : '-25.00', $html);
            }
        }
    }

    public function test_contract_comparison_detects_financial_control_and_permission_regressions(): void
    {
        Gate::swap(new AccessGate($this->app, fn () => new User));
        Gate::before(fn () => true);
        $data = ReportFixture::make('summary', 'active');
        $html = view('reports::index', ['data' => $data, 'filterOptions' => ReportFixture::choices()])->render();
        $contract = ReportRedesignContract::from($html);
        foreach (['18432' => str_replace('18,432.50', '18,432.51', $html),
            'export' => str_replace('/exports/pdf', '/exports/xlsx', $html),
            'employee' => str_replace('value="qa-employee"', 'value="other-user"', $html),
            'disabled' => str_replace('type="submit"', 'type="submit" disabled', $html),
            'table' => str_replace('data-label="Ventas pagadas"', 'data-label="Otro significado"', $html),
        ] as $mutation => $changed) {
            $this->assertNotSame($html, $changed, $mutation);
            $this->assertNotSame($contract, ReportRedesignContract::from($changed), $mutation);
        }
    }

    public function test_sorting_definition_keeps_original_allowed_fields_filters_and_page_size(): void
    {
        foreach (array_keys(ReportDefinition::NAMES) as $report) {
            $data = ReportFixture::make($report);
            $html = view('reports::index', compact('data'))->render();
            $dom = $this->dom($html);
            $sorting = json_decode($dom->query('//script[@id="report-table-sorting"]')->item(0)->textContent, true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame(['fields' => array_keys($data->columns), 'allowed' => ReportDefinition::sorts($report),
                'sort' => $data->filters['sort'], 'direction' => $data->filters['direction'], 'filters' => [...$data->filters, 'per_page' => $data->perPage]], $sorting);
        }
    }

    private function dom(string $html): DOMXPath
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);

        return new DOMXPath($document);
    }
}
