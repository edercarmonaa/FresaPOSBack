<?php

namespace Tests\Feature;

use Illuminate\Validation\ValidationException;
use Modules\Core\Contracts\TableOrder;
use Tests\TestCase;

class TableOrderTest extends TestCase
{
    public function test_new_column_starts_ascending_and_repeated_click_toggles(): void
    {
        $this->assertSame(['price', 'asc'], TableOrder::next('price', 'name', 'desc', ['name', 'price']));
        $this->assertSame(['price', 'desc'], TableOrder::next('price', 'price', 'asc', ['price']));
        $this->assertSame(['price', 'asc'], TableOrder::next('price', 'price', 'desc', ['price']));
    }

    public function test_unapproved_sql_column_is_rejected(): void
    {
        $this->expectException(ValidationException::class);
        TableOrder::validate('price; DROP TABLE catalog_products', 'asc', ['price']);
    }

    public function test_unapproved_direction_is_rejected(): void
    {
        $this->expectException(ValidationException::class);
        TableOrder::validate('price', 'asc; SELECT 1', ['price']);
    }
}
