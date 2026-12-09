<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Auth\Access\Gate as AccessGate;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Modules\Reports\Contracts\ReportData;
use Modules\Users\Infrastructure\Persistence\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\ReportsRedesign\CashFixture;
use Tests\Fixtures\ReportsRedesign\CommercialFixture;
use Tests\Fixtures\ReportsRedesign\ReportFixture;
use Tests\Support\CashReportContract;
use Tests\Support\CommercialReportContract;
use Tests\TestCase;

class CashReportPresentationTest extends TestCase
{
    public static function cases(): array
    {
        $cases = [];
        foreach (CashFixture::REPORTS as $report) {
            foreach (CashFixture::STATES as $state) {
                foreach ([true, false] as $export) {
                    $cases[$report.' '.$state.' '.(int) $export] = [$report, $state, $export];
                }
            }
        }

        return $cases;
    }

    #[DataProvider('cases')]
    public function test_financial_data_controls_columns_links_exports_and_history_are_preserved(string $report, string $state, bool $export): void
    {
        Gate::swap(new AccessGate($this->app, fn () => new User));
        Gate::before(fn ($user, string $ability) => $ability === 'reports.export' && $export);
        View::addNamespace('cash_before', base_path('tests/Fixtures/ReportsRedesign/CashBefore'));
        $data = CashFixture::make($report, $state);
        $source = $data->jsonSerialize();
        $values = ['data' => $data, 'filterOptions' => ReportFixture::choices()];
        $before = view('cash_before::index', $values)->render();
        $after = view('reports::index', $values)->render();
        $this->assertSame(CashReportContract::from($before), CashReportContract::from($after));
        $this->assertSame($source, $data->jsonSerialize());
        $this->assertStringNotContainsString('<script>bad()', $after);
        $this->assertStringNotContainsString('<img src=x', $after);
    }

    public function test_open_sessions_and_active_corrections_never_receive_hidden_financial_estimates(): void
    {
        foreach (['cash-sessions' => ['expected_cash', 'counted_cash', 'difference'], 'corrections' => ['after_total', 'difference']] as $report => $keys) {
            $data = CashFixture::make($report);
            $dom = $this->dom(view('reports::index', compact('data'))->render());
            foreach ($keys as $key) {
                $this->assertNull($data->items[0][$key]);
                $index = array_search($key, array_keys($data->columns), true) + 1;
                $cell = $dom->query('//tbody/tr[1]/td['.$index.']')->item(0);
                $this->assertSame('—', trim($cell->textContent));
                $this->assertSame(0, $dom->query('.//*', $cell)->length);
            }
        }
    }

    public function test_contextual_priority_and_every_metric_is_rendered_once(): void
    {
        foreach (['cash-movements' => ['manual_in', 'manual_out', 'manual_net', 'movements'], 'cash-sessions' => ['sessions', 'open_sessions', 'closed_sessions'], 'cash-reconciliations' => ['closed_expected_cash', 'closed_counted_cash', 'closing_differences', 'closed_cash_sessions'], 'discounts' => ['discounts_total', 'discounted_sales', 'average_discount', 'zero_sales'], 'corrections' => ['corrections', 'confirmed_corrections', 'additional_collected']] as $report => $priority) {
            $data = CashFixture::make($report);
            $dom = $this->dom(view('reports::index', compact('data'))->render());
            $this->assertSame($priority, array_map(fn ($node) => $node->getAttribute('data-report-metric'), iterator_to_array($dom->query('//section[contains(@class,"report-kpis")]//*[@data-report-metric]'))));
            $this->assertSame(count($data->totals), $dom->query('//*[@data-report-metric]')->length);
            foreach ($data->totals as $key => $value) {
                $this->assertSame(1, $dom->query('//*[@data-report-metric="'.$key.'"]')->length);
            }
        }
    }

    public function test_global_comparisons_use_raw_totals_and_zero_net_does_not_certify_individual_closings(): void
    {
        foreach (['cash-movements' => ['manual_in', 'manual_out'], 'cash-sessions' => ['open_sessions', 'closed_sessions'], 'cash-reconciliations' => ['closed_expected_cash', 'closed_counted_cash']] as $report => $keys) {
            $data = CashFixture::make($report, 'partial');
            $dom = $this->dom(view('reports::index', compact('data'))->render());
            foreach ($keys as $key) {
                $rect = $dom->query('//*[@data-report-metric="'.$key.'"]//*[local-name()="rect"]')->item(0);
                $this->assertNotNull($rect);
                $this->assertSame((string) $data->totals[$key], $rect->getAttribute('width'));
            }
        }
        $data = CashFixture::make('cash-reconciliations', 'compensated');
        $html = view('reports::index', compact('data'))->render();
        $this->assertStringContainsString('pueden compensarse', $html);
        $this->assertStringNotContainsString('Todos los cierres están conciliados', $html);
    }

    public function test_discount_units_statuses_and_signed_amounts_preserve_source_values(): void
    {
        $data = CashFixture::make('discounts');
        $html = view('reports::index', compact('data'))->render();
        $this->assertStringContainsString('Porcentaje', $html);
        $this->assertStringContainsString('Fijo', $html);
        $dom = $this->dom($html);
        $this->assertSame('15.00%', trim($dom->query('//tbody/tr[1]/td[@data-label="Valor autorizado"]')->item(0)->textContent));
        $this->assertSame('$15.00', trim($dom->query('//tbody/tr[2]/td[@data-label="Valor autorizado"]')->item(0)->textContent));
        $data = CashFixture::make('cash-movements', 'negative');
        $html = view('reports::index', compact('data'))->render();
        $this->assertSame('-$25.00', trim($this->dom($html)->query('//*[@data-report-metric="manual_net"]//*[contains(@class,"report-metric-value")]')->item(0)->textContent));
        $this->assertStringNotContainsString('Faltante', $html);
    }

    public function test_contract_detects_financial_permission_and_historical_mutations(): void
    {
        $data = CashFixture::make('discounts');
        $html = view('reports::index', compact('data'))->render();
        $contract = CashReportContract::from($html);
        foreach (['817.50' => '818.50', 'Elena López' => 'Ana Carmona', 'percent' => 'fixed', '1,200.50' => '1,201.50'] as $from => $to) {
            $changed = str_replace($from, $to, $html);
            $this->assertNotSame($html, $changed);
            $this->assertNotSame($contract, CashReportContract::from($changed));
        }
    }

    public function test_previous_summary_sales_products_and_payments_keep_their_contracts(): void
    {
        View::addNamespace('cash_before', base_path('tests/Fixtures/ReportsRedesign/CashBefore'));
        foreach (['summary', 'sales', 'products', 'payments'] as $report) {
            $data = $report === 'summary' ? ReportFixture::make($report) : CommercialFixture::make($report);
            $before = view('cash_before::index', compact('data'))->render();
            $after = view('reports::index', compact('data'))->render();
            $this->assertSame(CommercialReportContract::from($before), CommercialReportContract::from($after));
        }
    }

    public function test_unavailable_totals_have_no_graphs_and_unknown_states_remain_literal(): void
    {
        foreach (CashFixture::REPORTS as $report) {
            $data = CashFixture::make($report, 'unavailable');
            $html = view('reports::index', compact('data'))->render();
            $dom = $this->dom($html);
            $this->assertSame(0, $dom->query('//*[@data-report-metric]//*[local-name()="rect"]')->length);
            $this->assertStringContainsString('No disponible', $html);
        }
        $base = CashFixture::make('corrections');
        $items = $base->items;
        $items[0]['status'] = 'future-state <img src=x onerror=bad()>';
        $data = new ReportData(...array_replace(get_object_vars($base), ['items' => $items]));
        $dom = $this->dom(view('reports::index', compact('data'))->render());
        $cell = $dom->query('//tbody/tr[1]/td[@data-label="Estado"]')->item(0);
        $this->assertSame($items[0]['status'], trim($cell->textContent));
        $this->assertSame(0, $dom->query('.//*', $cell)->length);
    }

    private function dom(string $html): DOMXPath
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);

        return new DOMXPath($document);
    }
}
