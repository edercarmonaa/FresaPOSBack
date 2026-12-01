<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_sales', function (Blueprint $table): void {
            // NULL identifica la regla histórica sin actualizar ventas existentes.
            $table->unsignedTinyInteger('monetary_scale')->nullable();
        });
        // El DEFAULT se añade después: no rellena ni reescribe filas históricas.
        DB::statement('ALTER TABLE sales_sales ADD CONSTRAINT sales_monetary_scale_default DEFAULT 2 FOR monetary_scale');
        DB::statement('ALTER TABLE sales_sales ADD CONSTRAINT sales_monetary_scale_valid CHECK (monetary_scale IS NULL OR monetary_scale IN (2,4))');
        DB::statement('ALTER TABLE sales_sales DROP CONSTRAINT sales_authorized_discount');
        $this->discountConstraint(true);
        DB::statement('ALTER TABLE sales_sales ADD CONSTRAINT sales_cent_amounts CHECK (monetary_scale IS NULL OR monetary_scale=4 OR (subtotal=ROUND(subtotal,2) AND discount_amount=ROUND(discount_amount,2) AND total=ROUND(total,2)))');
        DB::unprepared("CREATE TRIGGER sales_monetary_scale_immutable ON sales_sales AFTER UPDATE AS BEGIN SET NOCOUNT ON;
            IF EXISTS(SELECT id,monetary_scale FROM deleted EXCEPT SELECT id,monetary_scale FROM inserted)
                THROW 51055, 'La versión monetaria de una venta es inmutable.', 1;
            END");
    }

    public function down(): void
    {
        $name = DB::selectOne('SELECT DB_NAME() AS database_name')->database_name;
        if (! str_ends_with(strtolower($name), '_test')) {
            throw new RuntimeException('Rollback permitido únicamente en bases _test.');
        }
        if (DB::table('sales_sales')->where('monetary_scale', 2)->exists()) {
            throw new RuntimeException('No se elimina la versión monetaria de ventas existentes.');
        }
        DB::unprepared('DROP TRIGGER sales_monetary_scale_immutable');
        DB::statement('ALTER TABLE sales_sales DROP CONSTRAINT sales_monetary_scale_default');
        DB::statement('ALTER TABLE sales_sales DROP CONSTRAINT sales_cent_amounts');
        DB::statement('ALTER TABLE sales_sales DROP CONSTRAINT sales_authorized_discount');
        $this->discountConstraint(false);
        DB::statement('ALTER TABLE sales_sales DROP CONSTRAINT sales_monetary_scale_valid');
        Schema::table('sales_sales', fn (Blueprint $table) => $table->dropColumn('monetary_scale'));
    }

    private function discountConstraint(bool $versioned): void
    {
        $scale = $versioned ? 'COALESCE(monetary_scale,4)' : '4';
        DB::statement("ALTER TABLE sales_sales ADD CONSTRAINT sales_authorized_discount CHECK (
            (discount_type IS NULL AND discount_value IS NULL AND discount_authorized_by IS NULL AND discount_authorized_at IS NULL AND discount_amount=0)
            OR (discount_type IS NOT NULL AND discount_value IS NOT NULL AND discount_authorized_by IS NOT NULL AND discount_authorized_at IS NOT NULL AND discount_value>0
                AND ((discount_type COLLATE Latin1_General_100_BIN2='fixed' AND discount_value<=subtotal AND discount_amount=ROUND(discount_value,{$scale}))
                    OR (discount_type COLLATE Latin1_General_100_BIN2='percent' AND discount_value BETWEEN 1 AND 100 AND discount_value=FLOOR(discount_value)
                        AND discount_amount=ROUND(CAST(subtotal AS decimal(21,4))*TRY_CONVERT(decimal(7,4),discount_value)/100,{$scale})))))");
    }
};
