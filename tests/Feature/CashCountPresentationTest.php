<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Blade;
use Modules\Cash\Http\CashDateTime;
use Tests\Fixtures\UI07C\FixtureData;
use Tests\TestCase;

class CashCountPresentationTest extends TestCase
{
    public function test_blind_count_is_in_a_closed_modal_with_two_actions_and_no_expected_cash(): void
    {
        $html = Blade::render(FixtureData::source('closing-panel'), FixtureData::closing('blind'));
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $xpath = new DOMXPath($document);
        $this->assertCount(1, $xpath->query('//dialog[@data-cash-count-dialog and not(@open)]//form[@*[name()="wire:submit"]="confirmClosing"]'));
        $buttons = $xpath->query('//dialog[@data-cash-count-dialog]//button');
        $this->assertCount(2, $buttons);
        $this->assertSame('Confirmar arqueo y cerrar caja', trim($buttons->item(0)->textContent));
        $this->assertSame('Cancelar', trim($buttons->item(1)->textContent));
        $this->assertSame('cancelClosing', $buttons->item(1)->getAttribute('wire:click'));
        $this->assertCount(2, $xpath->query('//dialog[@data-cash-count-dialog]//input | //dialog[@data-cash-count-dialog]//textarea'));
        $this->assertStringNotContainsString('Efectivo esperado', $html);
        $this->assertStringNotContainsString('data-closing-receipt', $html);
    }

    public function test_opening_and_movement_dates_have_seconds_without_changing_machine_timestamps(): void
    {
        $desk = Blade::render(FixtureData::source('cash-desk'), FixtureData::desk('open'));
        $this->assertStringContainsString('<dt class="ui-muted">Apertura</dt>', $desk);
        $this->assertStringContainsString('datetime="2026-11-27T12:00:00Z">2026-11-27 12:00:00</time>', $desk);
        $this->assertStringNotContainsString('El fondo inicial es efectivo de apertura;', $desk);
        $data = FixtureData::movements('open');
        $data['responsibles'] = ['01ARZ3NDEKTSV4RRFFQ69G5FAX' => 'Ana <script>example</script>'];
        $html = Blade::render(FixtureData::source('movements-panel'), $data);
        $this->assertStringContainsString('datetime="2026-11-27T13:00:00Z">2026-11-27 13:00:00</time>', $html);
        $this->assertStringContainsString('Ana &lt;script&gt;example&lt;/script&gt;', $html);
        $this->assertStringNotContainsString('01ARZ3NDEKTSV4RRFFQ69G5FAX', $html);
        $this->assertSame('2026-11-27 13:00:00', CashDateTime::format('2026-11-27T07:00:00-06:00'));
    }

    public function test_unknown_responsible_has_an_explicit_fallback(): void
    {
        $html = Blade::render(FixtureData::source('movements-panel'), FixtureData::movements('open'));
        $this->assertStringContainsString('Usuario no disponible', $html);
    }

    public function test_closing_summary_uses_the_same_opening_label_and_date_format(): void
    {
        $html = Blade::render(FixtureData::source('closing-panel'), FixtureData::closing('balanced'));
        $this->assertStringNotContainsString('Apertura UTC', $html);
        $this->assertStringContainsString('>Apertura</dt>', $html);
        $this->assertStringContainsString('2026-11-27 12:00:00', $html);
    }

    public function test_validation_errors_are_visible_inside_the_count_modal(): void
    {
        $html = Blade::render(FixtureData::source('closing-panel'), FixtureData::closing('error'));
        $this->assertStringContainsString('data-cash-count-errors', $html);
        $this->assertStringContainsString('El importe requiere revisión.', $html);
    }
}
