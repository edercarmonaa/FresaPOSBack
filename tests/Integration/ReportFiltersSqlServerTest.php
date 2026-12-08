<?php

namespace Tests\Integration;

use DOMDocument;
use DOMXPath;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Testing\TestResponse;
use Modules\Catalog\Contracts\CatalogAdministration;
use Modules\Catalog\Infrastructure\Persistence\ReadReportCatalogOptions;
use Modules\Reports\Application\ReportFilterChoices;
use Modules\Reports\Domain\ReportDefinition;
use Modules\Users\Contracts\UserAdministration;
use Modules\Users\Infrastructure\Persistence\ReadReportEmployeeOptions;
use Tests\Support\ReceiptsSqlServerTestCase;

class ReportFiltersSqlServerTest extends ReceiptsSqlServerTestCase
{
    private array $cookies = [];

    private function web(string $method, string $path, array $data = []): TestResponse
    {
        Auth::forgetGuards();
        Auth::shouldUse('web');
        $response = $this->call($method, $path, $data, $this->cookies, [], ['HTTP_ACCEPT' => 'text/html']);
        foreach ($response->headers->getCookies() as $cookie) {
            $this->cookies[$cookie->getName()] = $cookie->getValue();
        }

        return $response;
    }

    public function test_all_nine_pages_preserve_the_requested_period_and_read_names_without_mutating_finances(): void
    {
        $this->web('POST', '/login', ['username' => 'finance.fixture', 'password' => 'FinanceChanged!123'])->assertRedirect();
        $before = $this->financialState();
        foreach (array_keys(ReportDefinition::NAMES) as $report) {
            foreach (['today', 'custom'] as $period) {
                $query = ['range' => $period, ...($period === 'custom' ? ['from' => '2026-11-17', 'until' => '2026-11-17'] : [])];
                $response = $this->web('GET', '/reports/'.$report.'?'.http_build_query($query))->assertOk()->assertViewHas('selectedRange', $period);
                $document = new DOMDocument;
                @$document->loadHTML('<?xml encoding="UTF-8">'.$response->getContent(), LIBXML_NONET);
                $xpath = new DOMXPath($document);
                $this->assertCount($period === 'custom' ? 0 : 2, $xpath->query('//label[@data-report-date-field and @hidden]'));
                $this->assertCount(1, $xpath->query('//select[@name="employee_id"]/option[text()="Finance fixture"]'));
                if (in_array('product_id', ReportDefinition::filters($report), true)) {
                    $this->assertCount(1, $xpath->query('//select[@name="product_id"]/option[text()="Checkout product"]'));
                    $this->assertCount(1, $xpath->query('//select[@name="category_id"]/option[text()="Checkout fixture"]'));
                }
            }
        }
        foreach (['yesterday', 'last_seven_days', 'current_month', 'previous_month'] as $period) {
            $this->web('GET', '/reports?range='.$period)->assertOk()->assertViewHas('selectedRange', $period);
        }
        $this->web('GET', '/reports')->assertOk()->assertViewHas('selectedRange', 'today');
        $this->assertSame($before, $this->financialState());
    }

    public function test_options_include_inactive_deleted_and_renamed_records_and_keep_selected_ids(): void
    {
        $catalog = app(CatalogAdministration::class);
        $category = $catalog->createCategory($this->actor, ['name' => 'Categoría de prueba']);
        $product = $catalog->createProduct($this->actor, ['name' => 'Producto de prueba', 'category_id' => $category->id, 'price' => '10']);
        $catalog->updateProduct($this->actor, $product->id, ['name' => 'Producto renombrado']);
        $catalog->deleteProduct($this->actor, $product->id);
        $catalog->setCategoryActive($this->actor, $category->id, false);
        $users = app(UserAdministration::class);
        $employee = $users->create($this->actor, ['name' => 'Empleado anterior', 'username' => 'report.previous', 'password' => 'EmployeeInitial!123']);
        $users->delete($this->actor, $employee->id);
        $options = app(ReportFilterChoices::class)->read($this->actor, 'summary');
        $this->assertSame('Producto renombrado', $options['product_id'][$product->id]);
        $this->assertSame('Categoría de prueba', $options['category_id'][$category->id]);
        $this->assertSame('Empleado anterior', $options['employee_id'][$employee->id]);
        $this->web('POST', '/login', ['username' => 'finance.fixture', 'password' => 'FinanceChanged!123'])->assertRedirect();
        $query = ['employee_id' => $employee->id, 'product_id' => $product->id, 'category_id' => $category->id];
        $response = $this->web('GET', '/reports?'.http_build_query($query))->assertOk();
        $response->assertViewHas('data', fn ($data) => array_intersect_key($data->filters, $query) === $query);
        $this->assertStringContainsString('value="'.$product->id.'" selected>Producto renombrado</option>', $response->getContent());
        $cashOptions = app(ReportFilterChoices::class)->read($this->actor, 'cash-movements');
        $this->assertSame(['employee_id'], array_keys($cashOptions));
    }

    public function test_name_sources_and_coordinator_reject_actors_without_financial_report_access(): void
    {
        $employee = app(UserAdministration::class)->create($this->actor, ['name' => 'Sin reportes', 'username' => 'report.denied', 'password' => 'EmployeeInitial!123']);
        foreach ([fn () => app(ReadReportEmployeeOptions::class)->names($employee->id, ['employee_id']),
            fn () => app(ReadReportCatalogOptions::class)->names($employee->id, ['product_id']),
            fn () => app(ReportFilterChoices::class)->read($employee->id, 'summary')] as $read) {
            try {
                $read();
                $this->fail('Opciones de reportes expuestas sin autorización.');
            } catch (AuthorizationException) {
                $this->assertTrue(true);
            }
        }
    }
}
