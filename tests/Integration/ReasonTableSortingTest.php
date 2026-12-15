<?php

namespace Tests\Integration;

use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Sales\Contracts\SaleOperationReasons;
use Tests\Support\ReasonsSqlServerTestCase;

final class ReasonTableSortingTest extends ReasonsSqlServerTestCase
{
    public function test_administrative_sorting_applies_before_pagination_and_preserves_filters(): void
    {
        $catalog = app(SaleOperationReasons::class);
        foreach (range(1, 11) as $number) {
            $suffix = str_pad((string) $number, 2, '0', STR_PAD_LEFT);
            $catalog->write($this->actor, 'create', [
                'code' => 'QA_SORT_'.$suffix,
                'name' => 'Motivo '.$suffix,
                'description' => 'Descripción '.$suffix,
                'operation' => 'sale_item_removal',
                'display_order' => $number,
            ], (string) Str::uuid());
        }
        $filters = ['administration' => true, 'operation' => 'sale_item_removal', 'is_active' => true, 'per_page' => 10];
        $first = $catalog->search($this->actor, $filters + ['sort' => 'code', 'direction' => 'desc']);
        $second = $catalog->search($this->actor, $filters + ['sort' => 'code', 'direction' => 'desc', 'page' => 2]);
        $this->assertSame(12, $first['total']);
        $this->assertSame('QA_SORT_11', $first['items'][0]['code']);
        $this->assertSame(['QA_SORT_01', 'QA_REMOVE'], array_column($second['items'], 'code'));

        foreach (['code', 'name', 'operation', 'description', 'display_order', 'is_active'] as $field) {
            $result = $catalog->search($this->actor, $filters + ['sort' => $field, 'direction' => 'asc']);
            $this->assertCount(10, $result['items']);
        }
        $this->assertSame('QA_REMOVE', $catalog->search($this->actor, $filters)['items'][0]['code']);
    }

    public function test_unsupported_sort_is_rejected(): void
    {
        $this->expectException(ValidationException::class);
        app(SaleOperationReasons::class)->search($this->actor, ['administration' => true, 'sort' => 'created_at']);
    }
}
