<?php

namespace Tests\Integration;

use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Auth\Application\SessionRegistry;
use Modules\Auth\Infrastructure\Models\AccessSession;
use Modules\Cash\Contracts\CashClosings;
use Modules\Cash\Contracts\CashMovements;
use Modules\Cash\Contracts\CashOperations;
use Modules\Catalog\Contracts\CatalogAdministration;
use Modules\Catalog\Contracts\CategoryQuery;
use Modules\Catalog\Contracts\ProductQuery;
use Modules\Catalog\Http\Livewire\Products;
use Modules\Users\Infrastructure\Persistence\Models\User;
use Tests\Support\ReconciliationSqlServerTestCase;

class TableSortingSqlServerTest extends ReconciliationSqlServerTestCase
{
    public function test_product_header_keeps_filters_resets_page_and_category_combo_includes_more_than_one_hundred_choices(): void
    {
        $rows = [];
        foreach (range(1, 101) as $index) {
            $rows[] = ['id' => strtolower((string) Str::ulid()), 'name' => 'Combo category '.$index,
                'is_active' => true, 'display_order' => $index, 'created_at' => now(), 'updated_at' => now()];
        }
        $this->database->table('catalog_categories')->insert($rows);
        $this->actingAs(User::query()->findOrFail($this->actor), 'web');
        $screen = new Products;
        $screen->search = 'Checkout';
        $screen->categoryFilter = $this->database->table('catalog_products')->where('id', $this->productId)->value('category_id');
        $screen->stateFilter = 'active';
        $screen->page = 2;
        $screen->sortBy('price');
        $this->assertSame(1, $screen->page);
        $this->assertSame('asc', $screen->direction);
        $screen->sortBy('price');
        $this->assertSame('desc', $screen->direction);
        $this->assertSame('Checkout', $screen->search);
        $this->assertSame('active', $screen->stateFilter);
        $data = $screen->render()->getData();
        $this->assertCount(102, $data['categories']);
        $this->assertSame($this->productId, $data['items'][0]['id']);
        $this->assertContains($rows[100]['id'], array_column($data['categories'], 'id'));
    }

    public function test_product_numeric_order_is_global_filtered_and_stable_across_pages(): void
    {
        $catalog = app(CatalogAdministration::class);
        $category = $catalog->createCategory($this->actor, ['name' => 'Sort products']);
        $ids = [];
        foreach (range(1, 12) as $amount) {
            $ids[$amount] = $catalog->createProduct($this->actor, ['name' => 'Sorted product '.$amount, 'category_id' => $category->id, 'price' => (string) $amount])->id;
        }
        $first = $catalog->products($this->actor, new ProductQuery(categoryId: $category->id, isActive: true, sort: 'price', direction: 'desc', perPage: 10));
        $second = $catalog->products($this->actor, new ProductQuery(categoryId: $category->id, isActive: true, sort: 'price', direction: 'desc', page: 2, perPage: 10));
        $this->assertSame(12, $first->total);
        $this->assertSame(array_values(array_reverse($ids)), array_column([...$first->items, ...$second->items], 'id'));
        $this->assertSame('12.0000', $first->items[0]->price);
        $this->assertSame('2.0000', $second->items[0]->price);
        foreach (['name', 'category', 'is_active'] as $sort) {
            $page = $catalog->products($this->actor, new ProductQuery(categoryId: $category->id, sort: $sort, direction: 'asc', perPage: 100));
            $this->assertCount(12, $page->items);
            $this->assertSame(array_column($page->items, 'id'), array_column($catalog->products($this->actor, new ProductQuery(categoryId: $category->id, sort: $sort, direction: 'asc', perPage: 100))->items, 'id'));
        }
    }

    public function test_category_name_priority_and_status_support_both_directions(): void
    {
        $catalog = app(CatalogAdministration::class);
        $a = $catalog->createCategory($this->actor, ['name' => 'Sorted A', 'display_order' => 20]);
        $b = $catalog->createCategory($this->actor, ['name' => 'Sorted B', 'display_order' => 10]);
        $catalog->setCategoryActive($this->actor, $b->id, false);
        foreach (['name' => [$a->id, $b->id], 'display_order' => [$b->id, $a->id], 'is_active' => [$b->id, $a->id]] as $sort => $expected) {
            foreach (['asc', 'desc'] as $direction) {
                $page = $catalog->categories($this->actor, new CategoryQuery(name: 'Sorted', perPage: 1, sort: $sort, direction: $direction));
                $this->assertSame($direction === 'asc' ? $expected[0] : $expected[1], $page->items[0]->id);
                $this->assertSame(2, $page->total);
            }
        }
    }

    public function test_movement_sort_preserves_balance_and_filters_before_pagination(): void
    {
        $movements = app(CashMovements::class);
        foreach (range(1, 12) as $amount) {
            $movements->record($this->actor, $this->sessionId, 'cash_in', (string) $amount, 'Sort movement '.$amount, (string) Str::uuid());
        }
        $balance = $movements->balance($this->actor);
        $filters = ['type' => 'cash_in', 'created_by' => $this->actor, 'sort' => 'amount', 'direction' => 'desc', 'per_page' => 10];
        $first = $movements->search($this->actor, $filters);
        $second = $movements->search($this->actor, [...$filters, 'page' => 2]);
        $this->assertSame(12, $first['total']);
        $this->assertSame('12.0000', $first['items'][0]->amount);
        $this->assertSame('2.0000', $second['items'][0]->amount);
        $this->assertSame($balance, $movements->balance($this->actor));
        foreach (['occurred_at', 'concept'] as $sort) {
            $this->assertCount(12, $movements->search($this->actor, ['sort' => $sort, 'direction' => 'asc'])['items']);
        }
        $this->expectException(ValidationException::class);
        $movements->search($this->actor, ['sort' => 'created_by; SELECT 1']);
    }

    public function test_closing_headers_sort_signed_money_and_historical_names_without_changing_receipts(): void
    {
        $closings = app(CashClosings::class);
        $cash = app(CashOperations::class);
        $registerId = $cash->current($this->actor)->register->id;
        $receipts = [];
        foreach (['102', '99', '100'] as $index => $count) {
            if ($index > 0) {
                $this->sessionId = $cash->open($this->actor, $registerId, '100', (string) Str::uuid())->id;
            }
            $receipts[] = $this->closeCount($count);
        }
        $before = $this->database->table('cash_reconciliations')->orderBy('id')->pluck('summary')->all();
        $ascending = $closings->history($this->actor, ['sort' => 'difference', 'direction' => 'asc', 'register_id' => $registerId]);
        $this->assertSame(['-1.0000', '0.0000', '2.0000'], array_column($ascending['items'], 'difference'));
        foreach (['register_name', 'closed_at', 'cash_session_id', 'expected_cash', 'counted_cash', 'difference'] as $sort) {
            foreach (['asc', 'desc'] as $direction) {
                $this->assertCount(3, $closings->history($this->actor, ['sort' => $sort, 'direction' => $direction])['items']);
            }
        }
        $this->assertSame($before, $this->database->table('cash_reconciliations')->orderBy('id')->pluck('summary')->all());
        foreach ($receipts as $receipt) {
            $this->assertSame($receipt, $closings->reconciliation($this->actor, $receipt['cash_session_id']));
        }
    }

    public function test_session_sort_is_applied_before_the_fifty_record_limit_and_keeps_user_scope(): void
    {
        foreach (range(1, 52) as $index) {
            AccessSession::query()->create(['user_id' => $this->actor, 'channel' => 'web', 'auth_method' => 'password',
                'session_hash' => hash('sha256', (string) $index), 'last_activity_at' => now()->addMinutes($index),
                'expires_at' => now()->addMinutes($index), 'created_at' => now()->addMinutes($index)]);
        }
        $registry = app(SessionRegistry::class);
        $sessions = $registry->listAuthorized($this->actor, $this->actor, 'expires_at', 'desc');
        $this->assertCount(50, $sessions);
        $this->assertSame(now()->addMinutes(52)->toISOString(), $sessions[0]['expires_at']);
        $this->assertSame(now()->addMinutes(3)->toISOString(), $sessions[49]['expires_at']);
        foreach (['channel', 'created_at', 'last_activity_at', 'state'] as $sort) {
            $this->assertCount(50, $registry->listAuthorized($this->actor, $this->actor, $sort, 'asc'));
        }
        $this->expectException(ValidationException::class);
        $registry->listAuthorized($this->actor, $this->actor, 'token_id');
    }
}
