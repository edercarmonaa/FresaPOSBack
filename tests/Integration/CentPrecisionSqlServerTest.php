<?php

namespace Tests\Integration;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Modules\Cash\Http\Livewire\CashClosingPanel;
use Modules\Cash\Http\Livewire\CashMovementsPanel;
use Modules\Catalog\Contracts\CatalogAdministration;
use Modules\Catalog\Http\Livewire\Products;
use Modules\Sales\Contracts\ConfirmedSalesDocuments;
use Modules\Sales\Contracts\DiscountProposal;
use Modules\Sales\Contracts\SaleCheckout;
use Modules\Sales\Contracts\SalesOperations;
use Modules\Sales\Http\Livewire\CheckoutPanel;
use Modules\Sales\Http\Livewire\DiscountPanel;
use Modules\Tickets\Contracts\SaleReceipts;
use Modules\Users\Infrastructure\Persistence\Models\User;
use Tests\Support\CorrectionsSqlServerTestCase;
use Tests\Support\TestDatabaseGuard;

class CentPrecisionSqlServerTest extends CorrectionsSqlServerTestCase
{
    private ?Migration $precisionSchema = null;

    private function installPrecision(): void
    {
        TestDatabaseGuard::assertConnected($this->database);
        $this->precisionSchema = require base_path('Modules/Sales/database/migrations/2026_12_01_000020_version_sale_monetary_precision.php');
        $this->database->transaction(fn () => $this->precisionSchema->up());
    }

    private function product(string $price): void
    {
        $catalog = app(CatalogAdministration::class);
        $categoryId = $catalog->product($this->actor, $this->productId)->categoryId;
        $this->productId = $catalog->createProduct($this->actor, ['name' => 'Cent precision fixture', 'category_id' => $categoryId, 'price' => $price])->id;
    }

    public function test_cent_discount_checkout_replay_and_confirmed_document_reconcile(): void
    {
        $this->installPrecision();
        $this->product('1.10');
        $sale = $this->discount($this->sale(), new DiscountProposal('percent', 5));
        $this->assertSame(2, $sale->sale->monetaryScale);
        $this->assertSame('0.0600', $sale->sale->discount);
        $this->assertSame('1.0400', $sale->sale->total);
        $key = (string) Str::uuid();
        $payments = [$this->payment('cash', '1.04', '2.00')];
        $revision = $this->revision($sale);
        foreach ([1, 2] as $attempt) {
            $closed = app(SaleCheckout::class)->confirm($this->actor, $sale->sale->id, $payments, $key, $revision);
            $this->assertSame('1.0400', $closed->sale->total);
        }
        $document = $this->database->transaction(fn () => app(ConfirmedSalesDocuments::class)->find($this->actor, $sale->sale->id));
        $this->assertSame('1.0400', $document->snapshot->sale->total);
        $this->assertSame(1, $this->database->table('sales_payments')->where('sale_id', $sale->sale->id)->count());
        $ticket = app(SaleReceipts::class)->view($this->actor, $sale->sale->id);
        $this->assertSame('1.0400', $ticket->total);
        $this->assertSame('0.0600', $ticket->discountAmount);
        $html = view('tickets::receipt', ['ticket' => $ticket, 'printing' => false, 'intent' => null])->render();
        $this->assertStringContainsString('$1.04', $html);
        $this->assertStringContainsString('−$0.06', $html);
    }

    public function test_migration_does_not_recalculate_legacy_finances_or_invalidate_document(): void
    {
        $this->product('1.10');
        $sale = $this->discount($this->sale(), new DiscountProposal('percent', 5));
        $closed = app(SaleCheckout::class)->confirm($this->actor, $sale->sale->id, [$this->payment('cash', '1.0450', '2')], (string) Str::uuid(), $this->revision($sale));
        $before = $this->database->table('sales_sales')->where('id', $sale->sale->id)->first();
        $this->installPrecision();
        $after = (array) $this->database->table('sales_sales')->where('id', $sale->sale->id)->first();
        $this->assertNull($after['monetary_scale']);
        unset($after['monetary_scale']);
        $this->assertSame((array) $before, $after);
        $document = $this->database->transaction(fn () => app(ConfirmedSalesDocuments::class)->find($this->actor, $sale->sale->id));
        $this->assertSame('1.0450', $document->snapshot->sale->total);
        $this->assertSame(4, $document->snapshot->sale->monetaryScale);
    }

    public function test_new_price_snapshots_round_legacy_catalog_price_without_rewriting_product(): void
    {
        $this->installPrecision();
        $this->product('1.2345');
        $sale = $this->sale();
        $this->assertSame('1.2300', $sale->items[0]->unitPrice);
        $sale = app(SalesOperations::class)->changeQuantity($this->actor, $sale->sale->id, $sale->items[0]->id, 3);
        $this->assertSame('3.6900', $sale->sale->total);
        $this->assertSame('1.2345', app(CatalogAdministration::class)->product($this->actor, $this->productId)->price);
    }

    public function test_correction_retains_cent_policy_and_original_payments(): void
    {
        $this->installPrecision();
        $this->product('1.10');
        $sale = $this->discount($this->sale(), new DiscountProposal('percent', 5));
        $paid = app(SaleCheckout::class)->confirm($this->actor, $sale->sale->id, [$this->payment('cash', '1.04', '2')], (string) Str::uuid(), $this->revision($sale));
        $original = $this->database->table('sales_payments')->get()->all();
        $row = $this->reopen($paid);
        $row = $this->correction($row, 'edit', ['action' => 'quantity', 'item_id' => $paid->items[0]->id, 'quantity' => 2]);
        $this->assertSame('2.0900', $row['proposed']['total']);
        $this->assertSame('1.0500', $row['financial']['difference']);
        $result = $this->correction($row, 'confirm', ['payments' => [$this->payment('cash', '1.05', '2')]]);
        $this->assertSame('confirmed', $result['status']);
        $this->assertSame('2.0900', $result['sale']['total']);
        $this->assertEquals($original, $this->database->table('sales_payments')->where('id', $original[0]->id)->get()->all());
        $this->assertSame(2, app(SalesOperations::class)->sale($this->actor, $paid->sale->id)->sale->monetaryScale);
    }

    public function test_database_rejects_subcent_values_for_new_sales(): void
    {
        $this->installPrecision();
        $sale = $this->sale();
        try {
            $this->database->transaction(fn () => $this->database->table('sales_sales')->where('id', $sale->sale->id)->update(['subtotal' => '180.0001', 'total' => '180.0001']));
            $this->fail('SQL Server accepted subcent amounts in a cent sale.');
        } catch (QueryException $error) {
            $this->assertSame(547, (int) $error->errorInfo[1]);
        }
        $this->assertSame('180.0000', app(SalesOperations::class)->sale($this->actor, $sale->sale->id)->sale->total);
        try {
            $this->database->transaction(fn () => $this->database->table('sales_sales')->where('id', $sale->sale->id)->update(['monetary_scale' => 4]));
            $this->fail('SQL Server allowed changing the monetary policy.');
        } catch (QueryException $error) {
            $this->assertSame(51055, (int) $error->errorInfo[1]);
        }
        $this->assertSame(2, app(SalesOperations::class)->sale($this->actor, $sale->sale->id)->sale->monetaryScale);
        $this->assertCount(3, $this->database->select("SELECT name FROM sys.check_constraints WHERE parent_object_id=OBJECT_ID('sales_sales') AND name IN ('sales_monetary_scale_valid','sales_cent_amounts','sales_authorized_discount') AND is_disabled=0 AND is_not_trusted=0"));
    }

    public function test_product_form_preserves_unedited_historical_price_and_validates_new_capture(): void
    {
        $this->installPrecision();
        $this->product('1.2345');
        $panel = Livewire::actingAs(User::findOrFail($this->actor))->test(Products::class)->call('edit', $this->productId)
            ->assertSet('price', '1.23')->set('name', 'Renamed fixture')->call('save')->assertHasNoErrors();
        $this->assertSame('1.2345', app(CatalogAdministration::class)->product($this->actor, $this->productId)->price);
        $panel->call('edit', $this->productId)->set('price', '2.345')->call('save')->assertHasErrors('price');
        $this->assertSame('1.2345', app(CatalogAdministration::class)->product($this->actor, $this->productId)->price);
        $panel->set('price', '2.35')->call('save')->assertHasNoErrors();
        $this->assertSame('2.3500', app(CatalogAdministration::class)->product($this->actor, $this->productId)->price);
    }

    public function test_livewire_rejects_subcent_capture_without_payment_movement_or_discount_write(): void
    {
        $this->installPrecision();
        Livewire::actingAs(User::findOrFail($this->actor))->test(CashClosingPanel::class)
            ->call('beginClosing')->set('countedCash', '100.001')->set('observation', 'Decimal guard test')
            ->call('confirmClosing')->assertHasErrors('countedCash')->assertSet('submitted', false);
        $this->assertSame(0, $this->database->table('cash_reconciliations')->count());
        Livewire::test(CashMovementsPanel::class)->set('amount', '1.001')->set('concept', 'Invalid decimal fixture')
            ->call('recordMovement')->assertHasErrors('amount');
        $this->assertSame(0, $this->database->table('cash_movements')->count());
        $this->product('1.10');
        $sale = $this->sale();
        Livewire::test(DiscountPanel::class, ['saleId' => $sale->sale->id])
            ->call('prepare')->set('type', 'fixed')->set('value', '0.055')->call('confirm')->assertHasErrors('value')->assertSet('submitted', false);
        $this->assertSame('0.0000', app(SalesOperations::class)->sale($this->actor, $sale->sale->id)->sale->discount);
        $sale = $this->discount($sale, new DiscountProposal('percent', 5));
        $panel = Livewire::test(CheckoutPanel::class, ['saleId' => $sale->sale->id])->call('openCheckout')
            ->assertSet('payments.0.applied_amount', '1.04');
        $panel->set('payments.0.received_cash', '2.001')->call('confirmCheckout')->assertHasErrors('payments.0.received_cash')->assertSet('submitted', false);
        $this->assertSame(0, $this->database->table('sales_payments')->count());
        $panel->set('payments.0.received_cash', '2.00')->call('confirmCheckout')->assertHasNoErrors()->assertSee('Venta cobrada');
        $this->assertSame('1.0400', $this->database->table('sales_payments')->where('sale_id', $sale->sale->id)->value('applied_amount'));
    }
}
