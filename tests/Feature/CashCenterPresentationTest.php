<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Tests\Fixtures\UI07C\FixtureData;
use Tests\TestCase;

final class CashCenterPresentationTest extends TestCase
{
    public function test_opening_is_only_available_in_an_authorized_dialog(): void
    {
        Schema::swap(new class
        {
            public function hasTable(string $name): bool
            {
                return false;
            }
        });
        $blind = $this->render('cash-desk', FixtureData::desk('blind'));
        $this->assertCount(1, $blind->query('//*[@data-cash-blind-ready]'));
        $this->assertCount(0, $blind->query('//*[@data-fixture-child="movements"]'));
        $opening = $this->render('cash-desk', FixtureData::desk('opening'));
        $this->assertCount(0, $opening->query('//*[@data-cash-blind-ready]'));
        $this->assertCount(1, $opening->query('//button[@type="button"][@aria-controls="cash-opening-dialog"]'));
        $this->assertCount(1, $opening->query('//dialog[@id="cash-opening-dialog"][not(@open)]//form[@*[name()="wire:submit"]="openSession"]'));
        $this->assertCount(1, $opening->query('//input[@id="cash-fund"][@*[name()="wire:model"]="openingFund"][@inputmode="decimal"]'));
        $this->assertCount(0, $opening->query('//form//form'));
        foreach (['read-only', 'open', 'inactive', 'unprovisioned'] as $state) {
            $this->assertCount(0, $this->render('cash-desk', FixtureData::desk($state))->query('//dialog[@id="cash-opening-dialog"]'));
        }
    }

    public function test_history_is_separate_and_receipt_never_appears_in_blind_count(): void
    {
        $count = $this->render('closing-panel', FixtureData::closing('blind'));
        $this->assertCount(1, $count->query('//*[@data-cash-tab-panel="closing"]//button[@*[name()="wire:click"]="beginClosing"]'));
        $this->assertCount(1, $count->query('//*[@data-cash-tab-panel="history"]//form[@*[name()="wire:submit"]="filterHistory"]'));
        $this->assertCount(0, $count->query('//*[@data-cash-tab-panel="closing"]//table'));
        $this->assertCount(0, $count->query('//*[@data-closing-receipt]'));
        $this->assertCount(1, $count->query('//dialog[@data-cash-count-dialog]//textarea[@required][@id="closing-observation"]'));

        $pending = $this->render('closing-panel', FixtureData::closing('pending'));
        $this->assertCount(1, $pending->query('//dialog[@data-cash-count-dialog]//button[@*[name()="wire:click"]="queryClosing"]'));
        $this->assertCount(1, $pending->query('//dialog[@data-cash-count-dialog]//button[@type="submit"][@disabled]'));

        $receipt = $this->render('closing-panel', FixtureData::closing('shortage'));
        $this->assertCount(3, $receipt->query('//dialog[@data-cash-summary-dialog]//dl[@class="ui-cash-receipt-kpis"]/div'));
        $this->assertStringContainsString('-1.00', $receipt->query('//dl[@class="ui-cash-receipt-kpis"]')->item(0)->textContent);
        $this->assertCount(0, $receipt->query('//*[@data-closing-receipt and not(ancestor::dialog)]'));
    }

    private function render(string $view, array $data): DOMXPath
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.Blade::render(FixtureData::source($view), $data), LIBXML_NONET);

        return new DOMXPath($document);
    }
}
