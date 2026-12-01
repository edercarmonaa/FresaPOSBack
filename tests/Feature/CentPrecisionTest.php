<?php

namespace Tests\Feature;

use Illuminate\Validation\ValidationException;
use Modules\Cash\Contracts\PaymentMethodSnapshot;
use Modules\Core\Contracts\DecimalAmount;
use Modules\Core\Contracts\DecimalCapture;
use Modules\Sales\Application\SaleSnapshotCodec;
use Modules\Sales\Application\SalesRevision;
use Modules\Sales\Contracts\DiscountProposal;
use Modules\Sales\Contracts\SaleItemSnapshot;
use Modules\Sales\Contracts\SaleSnapshot;
use Modules\Sales\Contracts\SaleSummary;
use Modules\Sales\Domain\PaymentAllocation;
use Modules\Sales\Domain\SaleState;
use Modules\Sales\Domain\SaleTotals;
use Modules\Sales\Domain\SaleType;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CentPrecisionTest extends TestCase
{
    private function sale(int $scale): SaleSnapshot
    {
        $sale = new SaleSummary('sale', SaleType::Counter, SaleState::Open, null, 'actor', 'session', null, '1.1000', '0.0000', '1.1000', null, null, null, null, null, '2026-12-01', '2026-12-01', monetaryScale: $scale);
        $item = new SaleItemSnapshot('item', 'sale', 'product', 'Product', 'category', 'Category', '1.1000', 1, null, '1.1000', 1, null, null, null);

        return new SaleSnapshot($sale, [$item]);
    }

    public function test_authorized_example_and_legacy_rule_remain_distinct(): void
    {
        $discount = new DiscountProposal('percent', 5);
        $this->assertSame(['subtotal' => '1.1000', 'discount_amount' => '0.0600', 'total' => '1.0400'], SaleTotals::calculate($this->sale(2), $discount));
        $this->assertSame(['subtotal' => '1.1000', 'discount_amount' => '0.0550', 'total' => '1.0450'], SaleTotals::calculate($this->sale(4), $discount));
        $this->assertSame('0.0550', DecimalAmount::from('1.1000')->percentage(5)->value);
    }

    public function test_historical_codec_and_revision_keep_the_original_contract(): void
    {
        $sale = $this->sale(4);
        $encoded = SaleSnapshotCodec::encode($sale);
        unset($encoded['sale']['monetaryScale']);
        $this->assertSame(4, SaleSnapshotCodec::decode($encoded)->sale->monetaryScale);
        $this->assertSame(SalesRevision::of($sale), SalesRevision::of(SaleSnapshotCodec::decode($encoded)));
        $this->assertNotSame(SalesRevision::of($sale), SalesRevision::of($this->sale(2)));
        $this->assertSame(2, SaleSnapshotCodec::decode(SaleSnapshotCodec::encode($this->sale(2)))->sale->monetaryScale);
    }

    public static function captures(): array
    {
        return [['0', true], ['0.00', true], ['1.2', true], ['999999999999999.99', true], ['1.234', false], ['1.0000', false], ['1,20', false], ['1e2', false], ['-1', false], ['', false], [1.23, false]];
    }

    #[DataProvider('captures')]
    public function test_capture_accepts_only_explicit_zero_to_two_decimal_digits(mixed $value, bool $valid): void
    {
        if (! $valid) {
            $this->expectException(ValidationException::class);
        }
        DecimalCapture::require($value, 'amount');
        $this->assertTrue($valid);
    }

    public function test_payment_errors_identify_the_exact_field(): void
    {
        try {
            DecimalCapture::payments([['applied_amount' => '1.00', 'received_cash' => '1.001']]);
            $this->fail('A fractional-cent payment was accepted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('payments.0.received_cash', $exception->errors());
        }
    }

    public function test_cent_payment_plan_accepts_canonical_storage_and_rejects_fractional_change(): void
    {
        $method = new PaymentMethodSnapshot('cash', 'cash', 'Cash', true, 1);
        $payments = [['payment_method_id' => 'cash', 'applied_amount' => '1.0400', 'received_cash' => '2.0000']];
        $plan = PaymentAllocation::calculate('1.0400', [$method], $payments, monetaryScale: 2);
        $this->assertSame('0.9600', $plan->payments[0]->changeCash);
        $payments[0]['received_cash'] = '2.0001';
        $legacy = PaymentAllocation::calculate('1.0400', [$method], $payments);
        $this->assertSame('0.9601', $legacy->payments[0]->changeCash);
        $this->expectException(\InvalidArgumentException::class);
        PaymentAllocation::calculate('1.0400', [$method], $payments, monetaryScale: 2);
    }
}
