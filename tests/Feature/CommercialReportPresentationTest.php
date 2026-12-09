<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Auth\Access\Gate as AccessGate;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Modules\Reports\Application\ReportPresentation;
use Modules\Reports\Contracts\ReportData;
use Modules\Reports\Domain\ReportDefinition;
use Modules\Sales\Domain\SaleState;
use Modules\Users\Infrastructure\Persistence\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\ReportsRedesign\CommercialFixture;
use Tests\Fixtures\ReportsRedesign\ReportFixture;
use Tests\Support\CashReportContract;
use Tests\Support\CommercialReportContract;
use Tests\TestCase;

class CommercialReportPresentationTest extends TestCase
{
    public static function cases(): array
    {
        $cases = [];
        foreach (['sales', 'products', 'payments'] as $report) {
            foreach (['list', 'empty', 'active', 'partial', 'zero', 'negative', 'positive', 'unavailable', 'invalid-share', 'large', 'pdf-limit', 'pdf-overflow', 'xlsx-limit', 'xlsx-overflow', 'denied'] as $state) {
                foreach ([true, false] as $export) {
                    $cases[$report.' '.$state.' '.(int) $export] = [$report, $state, $export];
                }
            }
        }

        return $cases;
    }

    #[DataProvider('cases')]
    public function test_every_financial_value_control_column_link_and_export_boundary_is_preserved(string $report, string $state, bool $export): void
    {
        Gate::swap(new AccessGate($this->app, fn () => new User));
        Gate::before(fn ($user, string $ability) => $ability === 'reports.export' && $export);
        View::addNamespace('commercial_before', base_path('tests/Fixtures/ReportsRedesign/CommercialBefore'));
        $data = CommercialFixture::make($report, $state);
        $original = $data->jsonSerialize();
        $values = ['data' => $data, 'filterOptions' => ReportFixture::choices()];
        $before = view('commercial_before::index', $values)->render();
        $after = view('reports::index', $values)->render();
        $this->assertSame(CommercialReportContract::from($before), CommercialReportContract::from($after));
        $this->assertSame($original, $data->jsonSerialize());
        $this->assertStringNotContainsString('<script>bad()', $after);
        $this->assertStringNotContainsString('<img src=x', $after);
    }

    public function test_specialized_priorities_preserve_all_ten_two_and_twelve_metrics_once(): void
    {
        foreach (['sales' => ['confirmed_income', 'paid_sales', 'average_ticket', 'discounts_total'],
            'products' => ['units_sold', 'gross_items_amount'],
            'payments' => ['confirmed_income', 'payments_total', 'reconciliation_difference', 'paid_sales']] as $report => $priority) {
            $data = CommercialFixture::make($report);
            $dom = $this->dom(view('reports::index', compact('data'))->render());
            $this->assertSame($priority, array_map(fn ($node) => $node->getAttribute('data-report-metric'), iterator_to_array($dom->query('//section[contains(@class,"report-kpis")]//*[@data-report-metric]'))));
            $this->assertSame(count($data->totals), $dom->query('//*[@data-report-metric]')->length);
            foreach ($data->totals as $key => $value) {
                $this->assertSame(1, $dom->query('//*[@data-report-metric="'.$key.'"]')->length);
                $this->assertStringContainsString(ReportPresentation::metric($value), $dom->query('//*[@data-report-metric="'.$key.'"]')->item(0)->textContent);
            }
        }
    }

    public function test_page_scoped_graphs_preserve_source_order_history_unknown_methods_and_raw_shares(): void
    {
        foreach (['products', 'payments'] as $report) {
            $data = CommercialFixture::make($report, 'partial');
            $html = view('reports::index', compact('data'))->render();
            $dom = $this->dom($html);
            $visual = $dom->query('//*[@data-commercial-visual]')->item(0);
            $this->assertStringContainsString('página', $visual->textContent);
            $labels = $dom->query($report === 'products' ? './/*[contains(@class,"report-commercial-bar-label")]/strong' : './/tbody/tr/td[@data-label="Método"]', $visual);
            $this->assertSame(count($data->items), $labels->length);
            foreach ($data->items as $index => $item) {
                $this->assertSame($report === 'products' ? $item['product_name'] : ReportPresentation::value($item['method'], 'text', $data->timezone), trim($labels->item($index)->textContent));
            }
            $rects = $dom->query('//td//*[local-name()="rect"]');
            $this->assertSame(array_column($data->items, 'share'), array_map(fn ($rect) => $rect->getAttribute('width'), iterator_to_array($rects)));
        }
    }

    public function test_zero_payment_and_invalid_shares_do_not_generate_misleading_distributions(): void
    {
        $data = CommercialFixture::make('payments', 'zero');
        $html = view('reports::index', compact('data'))->render();
        $this->assertSame(0, $this->dom($html)->query('//*[@data-payment-share]')->length);
        $this->assertStringContainsString('Estado neutral', $html);
        $this->assertStringContainsString('No disponible', $html);
        $data = CommercialFixture::make('payments', 'invalid-share');
        $html = view('reports::index', compact('data'))->render();
        $this->assertSame(0, $this->dom($html)->query('//*[@data-payment-share]')->length);
        $this->assertStringContainsString('-2.00', $html);
        $this->assertStringContainsString('125.00', $html);
    }

    public function test_signed_difference_and_comparison_still_detect_value_and_share_mutations(): void
    {
        Gate::swap(new AccessGate($this->app, fn () => new User));
        Gate::before(fn () => true);
        $data = CommercialFixture::make('payments', 'negative');
        $html = view('reports::index', compact('data'))->render();
        $this->assertStringContainsString('-<span class="report-currency">$</span>590.00', $html);
        $contract = CommercialReportContract::from($html);
        foreach (['590.00' => '590.01', '60.00' => '61.00', 'voucher' => 'replaced-method', '/exports/pdf' => '/exports/xlsx'] as $old => $new) {
            $changed = str_replace($old, $new, $html);
            $this->assertNotSame($html, $changed);
            $this->assertNotSame($contract, CommercialReportContract::from($changed));
        }
    }

    public function test_other_six_reports_keep_their_existing_contracts(): void
    {
        View::addNamespace('commercial_before', base_path('tests/Fixtures/ReportsRedesign/CommercialBefore'));
        foreach (array_diff(array_keys(ReportDefinition::NAMES), ['sales', 'products', 'payments']) as $report) {
            $data = ReportFixture::make($report);
            $this->assertSame(CashReportContract::from(view('commercial_before::index', compact('data'))->render()), CashReportContract::from(view('reports::index', compact('data'))->render()));
        }
    }

    public function test_all_real_sale_states_keep_their_existing_label_and_contract(): void
    {
        View::addNamespace('commercial_before', base_path('tests/Fixtures/ReportsRedesign/CommercialBefore'));
        $base = CommercialFixture::make('sales');
        foreach (SaleState::cases() as $state) {
            $items = $base->items;
            $items[0]['status'] = $state->value;
            $data = new ReportData(...array_replace(get_object_vars($base), ['items' => $items]));
            $before = view('commercial_before::index', compact('data'))->render();
            $after = view('reports::index', compact('data'))->render();
            $this->assertSame(CommercialReportContract::from($before), CommercialReportContract::from($after));
            $cell = $this->dom($after)->query('//tbody/tr[1]/td[@data-label="Estado"]')->item(0);
            $this->assertSame(ReportPresentation::value($state->value, 'text', $data->timezone), trim($cell->textContent));
        }
    }

    private function dom(string $html): DOMXPath
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);

        return new DOMXPath($document);
    }
}
