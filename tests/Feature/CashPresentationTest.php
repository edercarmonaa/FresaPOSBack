<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Modules\Cash\Http\CashDateTime;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\UI07C\FixtureData;
use Tests\Support\DecimalPresentationExpectations;
use Tests\TestCase;

class CashPresentationTest extends TestCase
{
    public static function states(): array
    {
        $cases = [];
        foreach (['cash-desk' => ['unprovisioned', 'ready', 'inactive', 'read-only', 'open', 'blind', 'schema-missing', 'status', 'error'], 'movements-panel' => ['open', 'pending', 'resolved', 'read-only', 'no-session', 'empty', 'last-page', 'error'], 'closing-panel' => ['idle', 'blind', 'pending', 'blocked', 'balanced', 'shortage', 'surplus', 'no-payments', 'empty', 'last-page', 'read-only', 'error']] as $view => $states) {
            foreach ($states as $state) {
                $cases[$view.' '.$state] = [$view, $state];
            }
        }

        return $cases;
    }

    #[DataProvider('states')]
    public function test_cash_presentation_keeps_controls_text_financial_values_and_permission_states(string $name, string $state): void
    {
        Schema::swap(new class($state !== 'schema-missing')
        {
            public function __construct(private bool $available) {}

            public function hasTable(string $table): bool
            {
                return $this->available && $table === 'cash_reconciliations';
            }
        });
        $data = match ($name) {
            'cash-desk' => FixtureData::desk($state),
            'movements-panel' => FixtureData::movements($state),
            'closing-panel' => FixtureData::closing($state),
        };
        $old = Blade::render(FixtureData::source($name, true), $data);
        $new = Blade::render(FixtureData::source($name), $data);
        $old = $this->updatedPresentation($old, $name);
        if ($name === 'closing-panel') {
            $old = $this->updatedFilterPresentation($old);
            $new = $this->normalizeCountMarkup($new);
        }
        if ($name === 'movements-panel') {
            $old = $this->normalizeMovementMarkup($old);
            $new = $this->normalizeMovementMarkup($new);
        }
        $this->assertSame($name === 'closing-panel' ? $this->closingContract(DecimalPresentationExpectations::html($old)) : $this->contract(DecimalPresentationExpectations::html($old)), $name === 'closing-panel' ? $this->closingContract($new) : $this->contract($new));
        $this->assertStringNotContainsString('<script>alert(', $new);
        if ($name === 'cash-desk' && $state === 'blind') {
            $this->assertStringNotContainsString('100.0000', $new);
            $this->assertStringNotContainsString('data-fixture-child="movements"', $new);
        }
        if ($name === 'closing-panel' && $state === 'blind') {
            $this->assertStringNotContainsString('Efectivo esperado', $new);
            $this->assertStringNotContainsString('data-closing-receipt', $new);
        }
    }

    public function test_operational_script_and_child_component_keys_are_byte_identical(): void
    {
        $old = file_get_contents(base_path('tests/Fixtures/UI07C/cash-desk.blade.php'));
        $new = file_get_contents(base_path('Modules/Cash/resources/views/livewire/cash-desk.blade.php'));
        foreach (['/@script.*?@endscript/s', '/<livewire:[^>]*\/>/'] as $pattern) {
            preg_match_all($pattern, $old, $before);
            preg_match_all($pattern, $new, $after);
            $this->assertNotEmpty($before[0]);
            $this->assertSame($before[0], $after[0]);
        }
    }

    private function updatedPresentation(string $html, string $name): string
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $dom = new DOMXPath($document);
        if ($name !== 'closing-panel') {
            foreach ($dom->query('//time') as $node) {
                $node->textContent = CashDateTime::format($node->getAttribute('datetime'));
            }
        }
        foreach ($dom->query('//dt[text()="Apertura UTC" or text()="Cierre UTC"]/following-sibling::dd[1]') as $node) {
            $node->textContent = CashDateTime::format(trim($node->textContent));
        }
        foreach ($dom->query('//dt[text()="Apertura (UTC)" or text()="Apertura UTC"]') as $node) {
            $node->textContent = 'Apertura';
        }
        foreach ($dom->query('//dt[text()="Cierre UTC"]') as $node) {
            $node->textContent = 'Cierre';
        }
        // Estas fixtures no aportan identidades válidas ni el mapa de nombres del recibo.
        foreach ($dom->query('//dt[text()="Usuario de apertura" or text()="Usuario de cierre"]/following-sibling::dd[1]') as $node) {
            $node->textContent = 'Usuario no disponible';
        }
        foreach ($dom->query('//p[text()="El fondo inicial es efectivo de apertura; no representa ingresos por ventas. El cierre requiere un conteo físico y resuelve la sesión completa."]') as $node) {
            $node->parentNode->removeChild($node);
        }
        if ($name === 'movements-panel') {
            foreach ($dom->query('//th[text()="Fecha UTC / referencia"]') as $node) {
                $node->textContent = 'Fecha / referencia';
            }
            foreach ($dom->query('//td[@data-label="Fecha UTC"]') as $node) {
                $node->setAttribute('data-label', 'Fecha');
            }
            // La fixture histórica no contiene el mapa de identidades; no mostrar su ULID como nombre.
            foreach ($dom->query('//td[@data-label="Concepto"]/span') as $node) {
                $node->textContent = 'Usuario no disponible';
            }
        }
        foreach ($dom->query('//button[@type="submit" and text()="Confirmar conteo y cerrar caja"]') as $node) {
            $node->textContent = 'Confirmar arqueo y cerrar caja';
        }

        return $document->saveHTML();
    }

    private function normalizeCountMarkup(string $html): string
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $dom = new DOMXPath($document);
        foreach ($dom->query('//*[@data-cash-count-errors or @data-cash-count-cancel]') as $node) {
            $node->parentNode->removeChild($node);
        }
        foreach ($dom->query('//*[@data-cash-count-open]') as $node) {
            $node->removeAttribute('data-cash-count-open');
        }

        return $document->saveHTML();
    }

    private function updatedFilterPresentation(string $html): string
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $dom = new DOMXPath($document);
        foreach (['closing-user' => ['Usuario de cierre', 'Todos los usuarios'], 'closing-register' => ['Caja', 'Todas las cajas']] as $id => [$label, $empty]) {
            $input = $document->getElementById($id);
            if (! $input) {
                continue;
            }
            $select = $document->createElement('select');
            $select->setAttribute('id', $id);
            $select->setAttribute('wire:model', $input->getAttribute('wire:model'));
            $option = $document->createElement('option', $empty);
            $option->setAttribute('value', '');
            $select->appendChild($option);
            $input->parentNode->replaceChild($select, $input);
            $dom->query('//label[@for="'.$id.'"]')->item(0)->textContent = $label;
        }
        foreach ($dom->query('//form[@*[name()="wire:submit"]="filterHistory"]') as $form) {
            $button = $document->createElement('button', 'Limpiar filtros');
            $button->setAttribute('type', 'button');
            $button->setAttribute('wire:click', 'clearFilters');
            $button->setAttribute('wire:loading.attr', 'disabled');
            $form->appendChild($button);
        }

        return $document->saveHTML();
    }

    private function closingContract(string $html): array
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $dom = new DOMXPath($document);
        $text = fn ($node) => $node ? trim(preg_replace('/\s+/u', ' ', $node->textContent)) : '';
        $controls = [];
        foreach ($dom->query('//form | //input | //select | //textarea | //option | //label | //button[@*[starts-with(name(), "wire:")]] | //a') as $node) {
            $attributes = [];
            foreach ($node->attributes as $attribute) {
                if (! in_array($attribute->name, ['class', 'style', 'title', 'aria-label', 'aria-haspopup', 'data-cash-history-summary'], true)) {
                    $attributes[$attribute->name] = in_array($attribute->name, ['disabled', 'required'], true) ? true : $attribute->value;
                }
            }
            ksort($attributes);
            $controls[] = [$node->nodeName, $attributes, $node->getAttribute('aria-label') ?: $text($node)];
        }
        $messages = [];
        foreach ($dom->query('//*[@role="alert" or @role="status"]') as $node) {
            if (! $node->hasAttribute('wire:target')) {
                $messages[] = $text($node);
            }
        }

        return ['controls' => $controls, 'messages' => $messages, 'receipt' => $text($dom->query('//*[@data-closing-receipt]')->item(0))];
    }

    private function normalizeMovementMarkup(string $html): string
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $dom = new DOMXPath($document);
        foreach ($dom->query('//*[@data-cash-movement-open or @data-cash-movement-errors or @id="cash-movement-dialog-title"] | //button[@*[name()="wire:click"]="prepareMovement" or @*[name()="wire:click"]="cancelMovement"]') as $node) {
            $node->parentNode->removeChild($node);
        }
        foreach ($dom->query('//dialog[@data-cash-movement-dialog]') as $dialog) {
            while ($dialog->firstChild) {
                $dialog->parentNode->insertBefore($dialog->firstChild, $dialog);
            }
            $dialog->parentNode->removeChild($dialog);
        }

        return $document->saveHTML();
    }

    private function contract(string $html): array
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $dom = new DOMXPath($document);
        foreach ($dom->query('//style') as $node) {
            $node->parentNode->removeChild($node);
        }
        $elements = [];
        foreach ($dom->query('//*') as $node) {
            $attributes = [];
            foreach ($node->attributes as $attribute) {
                if (! in_array($attribute->name, ['class', 'style'], true)) {
                    $attributes[$attribute->name] = in_array($attribute->name, ['disabled', 'required', 'hidden'], true) ? true : $attribute->value;
                }
            }
            ksort($attributes);
            $elements[] = [$node->nodeName, $attributes];
        }
        $text = [];
        foreach ($dom->query('//text()') as $node) {
            $value = trim(preg_replace('/\s+/u', ' ', $node->textContent));
            if ($value !== '') {
                $text[] = $value;
            }
        }

        return compact('elements', 'text');
    }
}
