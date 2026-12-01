<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\UI07C\FixtureData;
use Tests\TestCase;

class CashMovementModalTest extends TestCase
{
    public static function states(): array
    {
        return array_map(fn ($state) => [$state], ['open', 'error', 'resolved', 'read-only', 'no-session', 'pending']);
    }

    #[DataProvider('states')]
    public function test_form_is_in_a_closed_dialog_with_only_confirm_and_cancel(string $state): void
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.Blade::render(FixtureData::source('movements-panel'), FixtureData::movements($state)), LIBXML_NONET);
        $xpath = new DOMXPath($document);
        $allowed = ! in_array($state, ['read-only', 'no-session', 'pending'], true);
        $this->assertCount((int) $allowed, $xpath->query('//button[@*[name()="wire:click"]="openMovement" and @aria-haspopup="dialog"]'));
        $this->assertCount((int) $allowed, $xpath->query('//dialog[@data-cash-movement-dialog and not(@open) and @aria-labelledby="cash-movement-dialog-title"]'));
        $this->assertCount(0, $xpath->query('//form[@*[name()="wire:submit"]="recordMovement" and not(ancestor::dialog)]'));
        if ($allowed) {
            $buttons = $xpath->query('//dialog//button');
            $this->assertCount(2, $buttons);
            $this->assertSame('Confirmar movimiento', trim($buttons->item(0)->textContent));
            $this->assertSame('submit', $buttons->item(0)->getAttribute('type'));
            $this->assertSame('Cancelar', trim($buttons->item(1)->textContent));
            $this->assertSame('cancelMovement', $buttons->item(1)->getAttribute('wire:click'));
            $this->assertCount(3, $xpath->query('//dialog//input | //dialog//textarea | //dialog//select'));
            $this->assertSame('[0-9]{1,15}(\.[0-9]{1,2})?', $document->getElementById('cash-movement-amount')->getAttribute('pattern'));
            $this->assertCount((int) ($state === 'error'), $xpath->query('//dialog//*[@role="alert"]'));
        }
    }
}
