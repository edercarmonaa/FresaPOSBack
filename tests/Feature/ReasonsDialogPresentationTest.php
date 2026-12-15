<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Tests\Fixtures\UI07B\FixtureData;
use Tests\TestCase;

final class ReasonsDialogPresentationTest extends TestCase
{
    public function test_table_filters_pagination_and_empty_states_preserve_their_contract(): void
    {
        $dom = $this->render('list');
        $this->assertCount(7, $dom->query('//table/thead/tr/th[@scope="col"]'));
        $this->assertCount(2, $dom->query('//tbody/tr[@*[name()="wire:key"]]'));
        $this->assertCount(2, $dom->query('//tbody//button[starts-with(@*[name()="wire:click"],"edit(")]'));
        $this->assertCount(2, $dom->query('//tbody//button[starts-with(@*[name()="wire:click"],"changeStatus(")]'));
        $this->assertCount(1, $dom->query('//nav[@aria-label="Paginación de motivos"]//button[@disabled]'));
        $this->assertCount(1, $dom->query('//select[@*[name()="wire:model.live"]="filterOperation"]/option[@value="sale_cancellation"]'));
        $this->assertCount(1, $dom->query('//select[@*[name()="wire:model.live"]="filterActive"]/option[@value="inactive"]'));
        $this->assertCount(0, $dom->query('//dialog'));
        $all = $this->render('empty');
        $filtered = $this->render('empty', ['filterActive' => 'inactive']);
        $this->assertCount(1, $all->query('//h2[text()="No hay motivos configurados"]'));
        $this->assertCount(1, $filtered->query('//h2[text()="Sin resultados para estos filtros"]'));
        $this->assertCount(1, $filtered->query('//aside[@aria-label="Restricción operativa"]'));
    }

    public function test_dialog_preserves_save_bindings_confirmations_and_immutable_fields(): void
    {
        foreach (['create', 'edit', 'error', 'submitted', 'activate', 'deactivate'] as $state) {
            $dom = $this->render($state);
            $this->assertCount(1, $dom->query('//dialog[@id="sales-reason-dialog"][@*[name()="wire:ignore.self"]]'));
            $this->assertCount(0, $dom->query('//dialog[@open] | //form//form'));
            $this->assertCount(1, $dom->query('//dialog//form[@*[name()="wire:submit"]="save"]'));
            $this->assertCount(1, $dom->query('//dialog//button[@type="submit"][@*[name()="wire:confirm"]="¿Confirmas este cambio del catálogo de motivos?"]'));
            $this->assertCount(2, $dom->query('//dialog//button[@type="button"][@*[name()="wire:click"]="closeForm"]'));
            if (in_array($state, ['activate', 'deactivate'], true)) {
                $this->assertCount(0, $dom->query('//dialog//input | //dialog//select | //dialog//textarea'));

                continue;
            }

            foreach (['code', 'operation', 'name', 'description', 'displayOrder'] as $field) {
                $this->assertCount(1, $dom->query('//dialog//*[@*[name()="wire:model"]="'.$field.'"]'));
            }
            if ($state === 'edit') {
                $this->assertCount(2, $dom->query('//dialog//*[@disabled][@id="reason-code" or @id="reason-operation"]'));
            }
            if ($state === 'submitted') {
                $this->assertCount(1, $dom->query('//dialog//fieldset[@disabled]'));
            }
            if ($state === 'error') {
                $this->assertCount(1, $dom->query('//dialog//*[@id="reason-dialog-errors"][@role="alert"]'));
                $this->assertCount(1, $dom->query('//dialog//input[@id="reason-name"][@aria-invalid="true"][@aria-describedby="reason-dialog-errors"]'));
            }
        }
    }

    private function render(string $state, array $overrides = []): DOMXPath
    {
        $html = view('sales::livewire.reason-administration', array_replace(FixtureData::make($state), $overrides))->render();
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);

        return new DOMXPath($document);
    }
}
