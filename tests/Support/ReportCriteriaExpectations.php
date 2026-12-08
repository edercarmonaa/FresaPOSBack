<?php

namespace Tests\Support;

use DOMDocument;
use DOMXPath;

/** Retira únicamente la sección autorizada del HTML histórico esperado. */
final class ReportCriteriaExpectations
{
    public static function html(string $legacy): string
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$legacy, LIBXML_NONET);
        $xpath = new DOMXPath($document);
        foreach ($xpath->query('//main//section[h2[normalize-space(.)="Criterios del reporte"]]') as $section) {
            $section->parentNode->removeChild($section);
        }

        return $document->saveHTML();
    }
}
