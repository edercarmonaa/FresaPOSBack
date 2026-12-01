<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Blade;
use Tests\Fixtures\UI07C\FixtureData;
use Tests\TestCase;

class CashHistoryFiltersTest extends TestCase
{
    public function test_filters_use_named_options_and_keep_the_original_identifiers_and_actions(): void
    {
        $data = FixtureData::closing('idle');
        $data['filterOptions'] = [
            'users' => [['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAX', 'name' => 'Ana <script>test</script>']],
            'registers' => [['id' => FixtureData::SESSION, 'name' => 'Caja <Centro>']],
        ];
        $html = Blade::render(FixtureData::source('closing-panel'), $data);
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $xpath = new DOMXPath($document);
        $this->assertCount(1, $xpath->query('//form[@*[name()="wire:submit"]="filterHistory"]//input[@id="closing-date" and @type="date" and @*[name()="wire:model"]="date"]'));
        foreach (['closing-user' => ['closedBy', 'Todos los usuarios', $data['filterOptions']['users'][0]], 'closing-register' => ['registerId', 'Todas las cajas', $data['filterOptions']['registers'][0]]] as $id => [$binding, $empty, $option]) {
            $select = $document->getElementById($id);
            $this->assertSame('select', $select->nodeName);
            $this->assertSame($binding, $select->getAttribute('wire:model'));
            $options = $select->getElementsByTagName('option');
            $this->assertCount(2, $options);
            $this->assertSame('', $options->item(0)->getAttribute('value'));
            $this->assertSame($empty, $options->item(0)->textContent);
            $this->assertSame($option['id'], $options->item(1)->getAttribute('value'));
            $this->assertSame($option['name'], $options->item(1)->textContent);
        }
        $this->assertCount(1, $xpath->query('//select[@id="closing-state" and @*[name()="wire:model"]="historyStatus"]'));
        $this->assertCount(1, $xpath->query('//button[@type="button" and @*[name()="wire:click"]="clearFilters" and text()="Limpiar filtros"]'));
        $this->assertStringNotContainsString('<script>test</script>', $html);
        $this->assertStringContainsString('Caja &lt;Centro&gt;', $html);
    }

    public function test_empty_history_keeps_all_filter_controls_available(): void
    {
        $html = Blade::render(FixtureData::source('closing-panel'), FixtureData::closing('empty'));
        $this->assertStringContainsString('Todos los usuarios', $html);
        $this->assertStringContainsString('Todas las cajas', $html);
        $this->assertStringContainsString('Limpiar filtros', $html);
        $this->assertStringNotContainsString('Usuario de cierre (ULID)', $html);
        $this->assertStringNotContainsString('Caja (ULID)', $html);
    }
}
