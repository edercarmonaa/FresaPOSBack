<?php

namespace Tests\Support;

use DOMDocument;
use DOMXPath;

/** Equivalencia de contratos; normaliza solo cambios visuales explícitos. */
final class CommercialReportContract
{
    public static function from(string $html): array
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $dom = new DOMXPath($document);
        $labels = ['Sesión de caja (ID)' => 'Sesión Cash (ID)', 'Sesión de caja' => 'Sesión Cash',
            'ID del producto' => 'Producto ID', 'Diferencia de ventas menos pagos' => 'Diferencia Sales menos pagos'];
        foreach ($dom->query('//main//th/text() | //main//label/text() | //main//option/text() | //*[@data-report-metric]/dt/text() | //ul[@aria-label="Filtros activos"]/li/span/text()') as $text) {
            $value = trim($text->nodeValue);
            $colon = str_ends_with($value, ':');
            $label = $colon ? substr($value, 0, -1) : $value;
            if (isset($labels[$label])) {
                $text->nodeValue = $labels[$label].($colon ? ':' : '');
            }
        }
        foreach ($dom->query('//td[@data-label]') as $cell) {
            $label = $cell->getAttribute('data-label');
            if (isset($labels[$label])) {
                $cell->setAttribute('data-label', $labels[$label]);
            }
        }
        foreach (iterator_to_array($dom->query('//*[@data-commercial-decoration]')) as $decoration) {
            $decoration->parentNode->removeChild($decoration);
        }
        foreach (iterator_to_array($dom->query('//*[@data-commercial-wrap]')) as $wrapper) {
            $wrapper->parentNode->replaceChild($document->createTextNode($wrapper->textContent), $wrapper);
        }
        foreach ($dom->query('//*[@data-commercial-empty]') as $empty) {
            $cell = $empty->parentNode;
            while ($cell->firstChild) {
                $cell->removeChild($cell->firstChild);
            }
            $cell->appendChild($document->createTextNode('No hay operaciones para los filtros elegidos.'));
        }
        foreach ($dom->query('//*[contains(concat(" ",normalize-space(@class)," ")," report-metric-value ")] | //td[contains(concat(" ",normalize-space(@class)," ")," money ")]') as $value) {
            if (preg_match('/\A\s*-\$([0-9,]+\.[0-9]{2})\s*\z/', $value->textContent, $match)) {
                while ($value->firstChild) {
                    $value->removeChild($value->firstChild);
                }
                $value->appendChild($document->createTextNode('$-'.$match[1]));
            }
        }

        return ReportRedesignContract::from($document->saveHTML());
    }
}
