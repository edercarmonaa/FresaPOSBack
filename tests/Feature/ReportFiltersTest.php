<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Auth\Access\Gate as AccessGate;
use Illuminate\Support\Facades\Gate;
use Modules\Reports\Contracts\ReportData;
use Modules\Reports\Domain\ReportDefinition;
use Modules\Users\Infrastructure\Persistence\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\UI05\ReportFixture;
use Tests\TestCase;

class ReportFiltersTest extends TestCase
{
    public static function periods(): array
    {
        $cases = [];
        foreach (array_keys(ReportDefinition::NAMES) as $report) {
            foreach (['today', 'yesterday', 'last_seven_days', 'current_month', 'previous_month', 'custom'] as $period) {
                $cases[$report.' '.$period] = [$report, $period];
            }
        }

        return $cases;
    }

    #[DataProvider('periods')]
    public function test_all_report_filters_have_names_and_only_custom_period_shows_dates(string $report, string $period): void
    {
        Gate::swap(new AccessGate($this->app, fn () => new User));
        Gate::before(fn () => false);
        $base = ReportFixture::make($report);
        $id = '01arz3ndektsv4rrffq69g5fav';
        $fields = array_intersect(ReportDefinition::filters($report), ['employee_id', 'product_id', 'category_id']);
        $filters = [...$base->filters, ...array_fill_keys($fields, $id)];
        $data = new ReportData(...array_replace(get_object_vars($base), ['filters' => $filters]));
        $names = ['employee_id' => 'Ana <script>employee()</script>', 'product_id' => 'Fresa con crema', 'category_id' => 'Postres'];
        $html = view('reports::index', ['data' => $data, 'reportNames' => ReportDefinition::NAMES, 'selectedRange' => $period,
            'filterOptions' => array_map(fn ($name) => [$id => $name], $names)])->render();
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $xpath = new DOMXPath($document);
        foreach (['from', 'until'] as $field) {
            $input = $xpath->query('//form[contains(@class,"report-filters")]//input[@name="'.$field.'"]')->item(0);
            $this->assertSame($period !== 'custom', $input->hasAttribute('disabled'));
            $this->assertSame($period !== 'custom', $input->parentNode->hasAttribute('hidden'));
            $this->assertSame($filters[$field], $input->getAttribute('value'));
        }
        $this->assertSame($period, $xpath->query('//select[@name="range"]/option[@selected]')->item(0)->getAttribute('value'));
        foreach ($fields as $field) {
            $option = $xpath->query('//form[contains(@class,"report-filters")]//select[@name="'.$field.'"]/option[@selected]')->item(0);
            $this->assertSame($id, $option->getAttribute('value'));
            $this->assertSame($names[$field], $option->textContent);
            $this->assertCount(0, $xpath->query('//form[contains(@class,"report-filters")]//input[@name="'.$field.'"]'));
        }
        $this->assertStringNotContainsString('<script>employee()', $html);
        $this->assertStringNotContainsString('Ventas que usaron este método', $html);
        $this->assertCount(1, $xpath->query('//form[contains(@class,"report-filters")]//a[text()="Limpiar"]'));
        if (in_array('payment_method', ReportDefinition::filters($report), true)) {
            $this->assertStringStartsWith('Tipo de pago', trim($xpath->query('//select[@name="payment_method"]/parent::label')->item(0)->textContent));
        }
    }

    public function test_unavailable_selected_employee_keeps_the_identifier_without_broadening_the_query(): void
    {
        Gate::swap(new AccessGate($this->app, fn () => new User));
        Gate::before(fn () => false);
        $base = ReportFixture::make('cash-movements');
        $id = '01arz3ndektsv4rrffq69g5fav';
        $data = new ReportData(...array_replace(get_object_vars($base), ['filters' => [...$base->filters, 'employee_id' => $id]]));
        $html = view('reports::index', ['data' => $data, 'reportNames' => ReportDefinition::NAMES, 'filterOptions' => []])->render();
        $this->assertStringContainsString('value="'.$id.'" selected>Empleado no disponible</option>', $html);
    }
}
