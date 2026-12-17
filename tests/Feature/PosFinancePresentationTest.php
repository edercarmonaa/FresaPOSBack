<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Blade;
use Modules\Sales\Contracts\SaleSnapshot;
use Modules\Sales\Contracts\SalesOperations;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\UI08B\FixtureData;
use Tests\Support\DecimalPresentationExpectations;
use Tests\Support\ThousandsExpectations;
use Tests\TestCase;

class PosFinancePresentationTest extends TestCase
{
    public static function cases(): array
    {
        $cases = [];
        foreach (FixtureData::CASES as $panel => $states) {
            foreach ($states as $state) {
                $cases[$panel.' '.$state] = [$panel, $state];
            }
        }

        return $cases;
    }

    #[DataProvider('cases')]
    public function test_financial_presentation_preserves_values_controls_guards_and_escaping(string $panel, string $state): void
    {
        // Solo la vista de reapertura consulta el contrato; esta fixture no toca SQL.
        $this->app->instance(SalesOperations::class, new class
        {
            public function sale(string $actor, string $saleId): SaleSnapshot
            {
                return FixtureData::sale(closed: true);
            }
        });
        $data = FixtureData::make($panel, $state);
        $old = Blade::render(file_get_contents(base_path('tests/Fixtures/UI08B/'.$panel.'.blade.php')), $data);
        $new = view('sales::livewire.'.$panel, $data)->render();
        if ($panel === 'checkout-panel') {
            $old = Blade::render(file_get_contents(base_path('tests/Fixtures/Redesign/checkout-panel.blade.php')), $data);
            $this->assertSame($this->contract($old), $this->contract($new));
        } else {
            $this->assertSame($this->contract(ThousandsExpectations::html(DecimalPresentationExpectations::html($old))), $this->contract($new));
        }
        $this->assertStringNotContainsString('<script>alert(', $new);
    }

    public function test_only_root_presentation_classes_and_stylesheet_loader_change(): void
    {
        foreach (array_keys(FixtureData::CASES) as $panel) {
            $old = file_get_contents(base_path('tests/Fixtures/UI08B/'.$panel.'.blade.php'));
            $new = file_get_contents(base_path('Modules/Sales/resources/views/livewire/'.$panel.'.blade.php'));
            if ($panel === 'checkout-panel') {
                $this->assertSame(file_get_contents(base_path('tests/Fixtures/Redesign/checkout-panel.blade.php')), str_replace("\r\n", "\n", $new));
            } else {
                $this->assertSame(preg_replace('/<section class="/', '<section class="ui-finance-panel ', DecimalPresentationExpectations::capture($old), 1), DecimalPresentationExpectations::withoutDisplayFormatting(ThousandsExpectations::source($new)));
            }
        }
        $this->assertSame(file_get_contents(base_path('tests/Fixtures/Redesign/pos.blade.php')), str_replace("\r\n", "\n", file_get_contents(base_path('Modules/Sales/resources/views/pos.blade.php'))));
    }

    private function contract(string $html): array
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $dom = new DOMXPath($document);
        $elements = [];
        foreach ($dom->query('//body//*') as $node) {
            $attributes = [];
            foreach ($node->attributes as $attribute) {
                if ($attribute->name !== 'class') {
                    $attributes[$attribute->name] = $attribute->value;
                }
            }
            ksort($attributes);
            $elements[] = [$node->nodeName, $attributes];
        }
        $text = [];
        foreach ($dom->query('//body//text()') as $node) {
            $value = trim(preg_replace('/\s+/u', ' ', $node->textContent));
            if ($value !== '') {
                $text[] = $value;
            }
        }

        return compact('elements', 'text');
    }
}
