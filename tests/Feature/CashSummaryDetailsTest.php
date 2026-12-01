<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Blade;
use Tests\Fixtures\UI07C\FixtureData;
use Tests\TestCase;

class CashSummaryDetailsTest extends TestCase
{
    public function test_summary_displays_escaped_user_names_and_both_dates_with_seconds(): void
    {
        $data = FixtureData::closing('balanced');
        $data['receipt']['opened_by'] = '01ARZ3NDEKTSV4RRFFQ69G5FAX';
        $data['receipt']['closed_by'] = '01ARZ3NDEKTSV4RRFFQ69G5FAY';
        $data['receiptUserNames'] = ['01ARZ3NDEKTSV4RRFFQ69G5FAX' => 'Ana <script>test</script>', '01ARZ3NDEKTSV4RRFFQ69G5FAY' => 'Eder Carmona'];
        $original = $data['receipt'];
        $html = Blade::render(FixtureData::source('closing-panel'), $data);
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $xpath = new DOMXPath($document);
        foreach (['Usuario de apertura' => 'Ana <script>test</script>', 'Usuario de cierre' => 'Eder Carmona', 'Apertura' => '2026-11-27 12:00:00', 'Cierre' => '2026-11-27 18:00:00'] as $label => $value) {
            $this->assertSame($value, $xpath->query('//*[@data-closing-receipt]//dt[text()="'.$label.'"]/following-sibling::dd[1]')->item(0)->textContent);
        }
        $this->assertStringContainsString('Ana &lt;script&gt;test&lt;/script&gt;', $html);
        $this->assertStringNotContainsString('<script>test</script>', $html);
        $this->assertStringNotContainsString($original['opened_by'], $html);
        $this->assertStringNotContainsString($original['closed_by'], $html);
        $this->assertSame($original, $data['receipt']);
    }

    public function test_missing_user_names_do_not_display_identifiers_as_names(): void
    {
        $data = FixtureData::closing('balanced');
        $data['receipt']['opened_by'] = '01ARZ3NDEKTSV4RRFFQ69G5FAX';
        $data['receipt']['closed_by'] = '01ARZ3NDEKTSV4RRFFQ69G5FAY';
        $html = Blade::render(FixtureData::source('closing-panel'), $data);
        $this->assertSame(2, substr_count($html, 'Usuario no disponible'));
        $this->assertStringNotContainsString($data['receipt']['opened_by'], $html);
        $this->assertStringNotContainsString($data['receipt']['closed_by'], $html);
    }
}
