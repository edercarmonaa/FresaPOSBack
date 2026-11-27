<?php

namespace Tests\Fixtures\UI08B;

use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Modules\Cash\Contracts\PaymentMethodSnapshot;
use Modules\Sales\Contracts\SaleItemSnapshot;
use Modules\Sales\Contracts\SaleSnapshot;
use Modules\Sales\Contracts\SaleSummary;
use Modules\Sales\Domain\SaleState;
use Modules\Sales\Domain\SaleType;

final class FixtureData
{
    public const CASES = [
        'checkout-panel' => ['idle', 'cash', 'mixed', 'submitted', 'pending', 'error', 'zero', 'receipt', 'receipt-zero'],
        'sale-actions-panel' => ['idle', 'remove', 'cancel', 'no-reasons', 'submitted', 'pending', 'error', 'read-only', 'closed', 'result'],
        'discount-panel' => ['idle', 'percent', 'fixed', 'removing', 'submitted', 'error', 'closed', 'zero'],
        'correction-panel' => ['idle', 'read-only', 'reopen', 'add', 'quantity', 'item-note', 'note', 'remove', 'no-reasons', 'discount', 'discount-remove', 'confirm', 'no-difference', 'refund', 'discard', 'submitted', 'error', 'history', 'no-confirm', 'no-discount', 'long'],
    ];

    public static function sale(bool $discount = false, bool $closed = false): SaleSnapshot
    {
        $id = '01ARZ3NDEKTSV4RRFFQ69G5FAV';
        $date = '2026-11-27 12:00:00';
        $summary = new SaleSummary($id, SaleType::Counter, $closed ? SaleState::Closed : SaleState::Open, null, $id, $id, 'Nota ficticia', '90.0000', $discount ? '9.0000' : '0.0000', $discount ? '81.0000' : '90.0000', '202611270001', $closed ? $date : null, null, null, null, $date, $date, discountAuthorization: $discount ? ['type' => 'percent', 'value' => '10', 'authorized_at' => $date] : null);

        return new SaleSnapshot($summary, [new SaleItemSnapshot('line-1', $id, 'product-1', 'Producto ficticio <script>alert("escaped")</script>', 'category-1', 'Prueba', '45.0000', 2, 'Nota conservada', '90.0000', 1, null, null, null)]);
    }

    public static function make(string $panel, string $state): array
    {
        $zero = in_array($state, ['zero', 'receipt-zero'], true);
        $errors = new ViewErrorBag;
        if ($state === 'error') {
            $errors->put('default', new MessageBag(['operation' => 'Revisa la operación <script>alert("escaped")</script>.']));
        }
        $methods = [new PaymentMethodSnapshot('method-cash', 'cash', 'Efectivo de prueba', true, 1), new PaymentMethodSnapshot('method-card', 'card', 'Tarjeta de prueba', true, 2), new PaymentMethodSnapshot('method-transfer', 'transfer', 'Transferencia de prueba', true, 3)];
        $payments = [['payment_method_id' => 'method-cash', 'applied_amount' => '90.0000', 'received_cash' => '100.0000', 'reference' => '']];
        if ($state === 'mixed' || $panel === 'correction-panel') {
            $payments[] = ['payment_method_id' => 'method-transfer', 'applied_amount' => '10.0000', 'received_cash' => null, 'reference' => 'QA-REFERENCE'];
        }
        $line = ['id' => 'line-1', 'name' => 'Producto ficticio <script>alert("escaped")</script>', 'quantity' => 2, 'unit_price' => '45.0000', 'line_total' => '90.0000', 'note' => 'Nota ficticia', 'removed_at' => null];
        $original = ['closed_at' => '2026-11-27 12:00:00', 'total' => '90.0000', 'discount' => '0.0000', 'note' => 'Nota original', 'items' => [$line], 'payments' => [['method_code' => 'cash']]];
        $financial = ['original_total' => '90.0000', 'proposed_total' => $state === 'long' ? '9999999999999999.9999' : '100.0000', 'difference' => $state === 'no-difference' ? '0.0000' : ($state === 'refund' ? '-10.0000' : '10.0000'), 'requires_refund' => $state === 'refund', 'additional_paid' => '10.0000'];
        $current = ['id' => 'correction-1', 'folio' => '202611270001', 'cash_session_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'original' => $original, 'proposed' => $original, 'financial' => $financial, 'changes' => ['items', 'note', 'discount']];
        $current['proposed']['total'] = $financial['proposed_total'];
        $historyItem = $current + ['status' => 'confirmed', 'reopened_by' => 'Empleado QA', 'reopened_at' => '2026-11-27 12:01:00', 'confirmed_by' => 'Autorizador QA', 'confirmed_at' => '2026-11-27 12:02:00', 'observation' => 'Observación ficticia', 'sale' => $original];
        $action = ['no-reasons' => 'remove', 'submitted' => 'confirm', 'error' => 'confirm', 'no-difference' => 'confirm', 'refund' => 'confirm', 'no-confirm' => 'confirm', 'no-discount' => 'confirm', 'long' => 'confirm'][$state] ?? $state;
        $products = \Tests\Fixtures\UI08A\FixtureData::make('open')['products'];

        return compact('errors', 'methods', 'payments', 'products') + [
            'status' => $state === 'result' ? 'Operación recuperada sin duplicar efectos.' : '', 'pending' => $state === 'pending', 'submitted' => $state === 'submitted', 'opened' => ! in_array($state, ['idle', 'read-only', 'closed', 'history'], true),
            'receipt' => str_starts_with($state, 'receipt') ? ['folio' => '202611270001', 'total' => $zero ? '0.0000' : '90.0000', 'closed_at' => '2026-11-27 12:00:00', 'payments' => $zero ? [] : [['method_code' => 'cash', 'applied_amount' => '90.0000', 'received_cash' => '100.0000', 'change_cash' => '10.0000'], ['method_code' => 'transfer', 'applied_amount' => '10.0000', 'received_cash' => null, 'change_cash' => null]]] : [],
            'preview' => ['total' => $zero ? '0.0000' : '90.0000', 'remaining' => '0.0000', 'change' => '10.0000', 'subtotal' => '90.0000', 'discount_amount' => $zero ? '90.0000' : '9.0000', 'cash_applied' => '10.0000'],
            'sale' => self::sale(in_array($state, ['removing', 'zero', 'closed'], true), $state === 'closed'), 'canRemove' => $state !== 'read-only', 'canCancel' => $state !== 'read-only', 'formOpen' => ! in_array($state, ['idle', 'read-only', 'closed', 'result'], true),
            'action' => $panel === 'sale-actions-panel' ? ($state === 'cancel' ? 'cancel' : 'remove') : $action, 'target' => $line + ['total' => '90.0000'], 'reasons' => $panel === 'correction-panel' ? ['items' => $state === 'no-reasons' ? [] : [['code' => 'qa-reason', 'name' => 'Motivo ficticio autorizado']], 'total' => $state === 'no-reasons' ? 0 : 26] : ($state === 'no-reasons' ? [] : [['code' => 'qa-reason', 'name' => 'Motivo ficticio autorizado']]),
            'reasonTotal' => 26, 'reasonPage' => 1, 'payload' => ['reason_code' => 'qa-reason'], 'key' => 'qa-intent', 'result' => $state === 'result' ? ['state' => 'cancelled', 'total' => '90.0000'] : [], 'removing' => $state === 'removing', 'type' => $state === 'fixed' ? 'fixed' : 'percent',
            'current' => in_array($state, ['idle', 'read-only', 'reopen'], true) ? null : $current, 'history' => ['items' => $state === 'history' ? [$historyItem] : [], 'total' => $state === 'history' ? 11 : 0], 'canWrite' => $state !== 'read-only', 'canConfirm' => $state !== 'no-confirm', 'canDiscount' => $state !== 'no-discount',
            'actorContext' => 'qa-actor', 'saleId' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'discountType' => 'percent', 'productPage' => 1, 'historyPage' => 1,
        ];
    }
}
