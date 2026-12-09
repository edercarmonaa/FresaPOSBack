<?php

namespace Tests\Support;

use DOMDocument;
use DOMXPath;

/** Adaptación explícita de presentación; conserva los datos y contratos anteriores. */
final class CashReportContract
{
    public static function from(string $html): array
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $dom = new DOMXPath($document);
        $labels = ['ID de sesión de caja' => 'Sesión Cash (ID)', 'Sesión de caja' => 'Sesión Cash', 'Sesiones de caja' => 'Sesiones Cash'];
        foreach ($dom->query('//main//th/text() | //main//label/text() | //main//option/text() | //main//a/text() | //ul[@aria-label="Filtros activos"]/li/span/text()') as $text) {
            $value = trim($text->nodeValue);
            $colon = str_ends_with($value, ':');
            $label = $colon ? substr($value, 0, -1) : $value;
            if (isset($labels[$label])) {
                $text->nodeValue = $labels[$label].($colon ? ':' : '');
            }
        }
        foreach ($dom->query('//td[@data-label]') as $cell) {
            if (isset($labels[$cell->getAttribute('data-label')])) {
                $cell->setAttribute('data-label', $labels[$cell->getAttribute('data-label')]);
            }
        }
        foreach (iterator_to_array($dom->query('//*[@data-cash-decoration]')) as $decoration) {
            $decoration->parentNode->removeChild($decoration);
        }
        foreach (iterator_to_array($dom->query('//*[@data-cash-wrap]')) as $wrapper) {
            $wrapper->parentNode->replaceChild($document->createTextNode($wrapper->textContent), $wrapper);
        }
        foreach ($dom->query('//*[@data-cash-empty]') as $empty) {
            $cell = $empty->parentNode;
            while ($cell->firstChild) {
                $cell->removeChild($cell->firstChild);
            }
            $cell->appendChild($document->createTextNode('No hay operaciones para los filtros elegidos.'));
        }

        return CommercialReportContract::from($document->saveHTML());
    }
}
