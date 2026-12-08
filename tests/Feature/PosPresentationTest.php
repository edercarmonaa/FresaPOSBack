<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Auth\Access\Gate as AccessGate;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ViewErrorBag;
use Modules\Users\Infrastructure\Persistence\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\UI08A\FixtureData;
use Tests\Support\DecimalPresentationExpectations;
use Tests\Support\ThousandsExpectations;
use Tests\TestCase;

class PosPresentationTest extends TestCase
{
    public static function states(): array
    {
        return array_combine(FixtureData::STATES, array_map(fn ($state) => [$state], FixtureData::STATES));
    }

    #[DataProvider('states')]
    public function test_presentation_preserves_content_actions_bindings_and_guards(string $state): void
    {
        foreach ([true, false] as $permissions) {
            foreach ([true, false] as $schema) {
                Gate::swap(new AccessGate($this->app, fn () => new User));
                Gate::before(fn () => $permissions);
                Schema::swap(new class($schema)
                {
                    public function __construct(private bool $available) {}

                    public function hasTable(string $table): bool
                    {
                        return $this->available;
                    }

                    public function hasColumn(string $table, string $column): bool
                    {
                        return $this->available;
                    }
                });
                $values = FixtureData::make($state, $permissions);
                $old = Blade::render(FixtureData::source(true), $values);
                $new = Blade::render(FixtureData::source(false), $values);
                $this->assertSame($this->contract(ThousandsExpectations::html(DecimalPresentationExpectations::html($old))), $this->contract($new), $state);
                $this->assertStringNotContainsString('<script>alert(', $new);
                $this->assertErrorTargets($new, $values['errors']);
            }
        }
    }

    public function test_operational_script_child_keys_and_shared_partials_are_byte_identical(): void
    {
        $old = file_get_contents(base_path('tests/Fixtures/UI08A/point-of-sale.blade.php'));
        $new = file_get_contents(base_path('Modules/Sales/resources/views/livewire/point-of-sale.blade.php'));
        foreach (['/@script.*?@endscript/s', '/<livewire:[^>]+\/>/'] as $pattern) {
            preg_match_all($pattern, $old, $before);
            preg_match_all($pattern, $new, $after);
            $this->assertNotEmpty($before[0]);
            $this->assertSame($before[0], $after[0]);
        }
        foreach (['styles', 'pagination'] as $partial) {
            $current = file_get_contents(base_path('Modules/Sales/resources/views/partials/'.$partial.'.blade.php'));
            $this->assertSame(file_get_contents(base_path('tests/Fixtures/UI08A/'.$partial.'.blade.php')), $partial === 'pagination' ? ThousandsExpectations::source($current) : $current);
        }
    }

    public function test_only_explicit_presentation_changes_are_present_in_the_component_source(): void
    {
        $old = file_get_contents(base_path('tests/Fixtures/UI08A/point-of-sale.blade.php'));
        $new = file_get_contents(base_path('Modules/Sales/resources/views/livewire/point-of-sale.blade.php'));
        $expected = str_replace('<section class="pos"', '<section class="pos ui-pos-module"', $old);
        $expected = str_replace("            @if(\$saleId && in_array('sales.close'", "            <div class=\"ui-pos-financial ui-legacy-light\">\n            @if(\$saleId && in_array('sales.close'", $expected);
        $expected = str_replace('            <div class="pos-future pos-spaced">', "            </div>\n            <div class=\"pos-future pos-spaced\">", $expected);
        $expected = str_replace('$nextTick(() => $refs.panelHeading?.focus())', '$nextTick(() => setTimeout(() => $refs.panelHeading?.focus(), 30))', $expected);
        foreach (['saleNote' => 'pos-sale-note-error', 'quantity' => 'pos-quantity-error', 'itemNote' => 'pos-item-note-error'] as $field => $id) {
            $before = "@error('".$field."')<p id=\"".$id.'" class="pos-field-error">{{ $message }}</p>@enderror';
            $expected = str_replace($before, str_replace('@enderror', '@else<span id="'.$id.'" hidden></span>@enderror', $before), $expected);
        }
        $this->assertSame($expected, DecimalPresentationExpectations::withoutDisplayFormatting(ThousandsExpectations::source($new)));
    }

    private function assertErrorTargets(string $html, ViewErrorBag $errors): void
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $dom = new DOMXPath($document);
        foreach (['saleNote' => 'pos-sale-note', 'quantity' => 'pos-quantity', 'itemNote' => 'pos-item-note'] as $field => $id) {
            if (! $document->getElementById($id)) {
                continue;
            }
            $targets = $dom->query('//*[@id="'.$id.'-error"]');
            $this->assertSame(1, $targets->length);
            $target = $targets->item(0);
            $this->assertSame(! $errors->has($field), $target->hasAttribute('hidden'));
            $this->assertSame($errors->first($field), $target->textContent);
            if (! $errors->has($field)) {
                $this->assertSame('span', $target->nodeName);
                $this->assertSame(2, $target->attributes->length);
                $this->assertSame(0, $target->childNodes->length);
            }
            foreach (explode(' ', $document->getElementById($id)->getAttribute('aria-describedby')) as $reference) {
                $this->assertNotNull($document->getElementById($reference));
            }
        }
    }

    private function contract(string $html): array
    {
        // El orden de foco es una diferencia visual explícita, cubierta por la prueba de fuente y QA de teclado.
        $html = str_replace('$nextTick(() => setTimeout(() => $refs.panelHeading?.focus(), 30))', '$nextTick(() => $refs.panelHeading?.focus())', $html);
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $dom = new DOMXPath($document);
        // Excepción UI-09 autorizada: solo destinos vacíos ocultos, comprobados antes por assertErrorTargets.
        foreach ($dom->query('//span[@hidden and (@id="pos-sale-note-error" or @id="pos-quantity-error" or @id="pos-item-note-error")]') as $node) {
            $node->parentNode->removeChild($node);
        }
        foreach ($dom->query('//style') as $node) {
            $node->parentNode->removeChild($node);
        }
        foreach ($dom->query('//div[contains(concat(" ", @class, " "), " ui-pos-financial ")]') as $node) {
            while ($node->firstChild) {
                $node->parentNode->insertBefore($node->firstChild, $node);
            }
            $node->parentNode->removeChild($node);
        }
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
