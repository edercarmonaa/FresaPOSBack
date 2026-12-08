<?php

namespace Tests\Support;

use DOMDocument;
use DOMXPath;
use Modules\Core\Contracts\DecimalDisplay;
use Modules\Core\Contracts\IntegerDisplay;

/** Adaptaciones autorizadas de presentación; nunca transforma el HTML actual. */
final class ThousandsExpectations
{
    public static function html(string $legacy): string
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$legacy, LIBXML_NONET);
        $xpath = new DOMXPath($document);
        foreach ($xpath->query('//text()[not(ancestor::script or ancestor::style or ancestor::textarea or ancestor::option)]') as $text) {
            $text->nodeValue = preg_replace_callback('/(?<![\pL\d.,])(-?\d{4,}\.\d{2})(?!\d|\.\d)/u', fn ($m) => DecimalDisplay::format($m[1], true), $text->nodeValue);
            $text->nodeValue = preg_replace_callback('/\b([0-9]{4,})(?= filas\b)/u', fn ($m) => IntegerDisplay::format($m[1]), $text->nodeValue);
            $text->nodeValue = str_replace('Excel hasta 1000.', 'Excel hasta 1,000.', $text->nodeValue);
            if (in_array($text->parentNode->nodeName, ['dd', 'td'], true) && preg_match('/\A-?[0-9]{4,}\z/', trim($text->nodeValue))) {
                // Las columnas de conteos están marcadas como numéricas; no se toca folio/ID.
                if ($text->parentNode->nodeName === 'dd' || str_contains($text->parentNode->getAttribute('class'), 'money')) {
                    $text->nodeValue = IntegerDisplay::format(trim($text->nodeValue));
                }
            }
        }

        return $document->saveHTML();
    }

    /** Solo elimina wrappers de conteos y el argumento nuevo de agrupación decimal. */
    public static function source(string $current): string
    {
        $current = preg_replace_callback('/\\\\Modules\\\\Core\\\\Contracts\\\\IntegerDisplay::format(\((?:[^()]++|(?1))*\))/', fn ($m) => substr($m[1], 1, -1), $current);
        $current = preg_replace('/DecimalDisplay::format\(([^()]*)\s*, true\)/', 'DecimalDisplay::format($1)', $current);

        return str_replace("isset(\$target['quantity']) ? \$target['quantity'] : ''", "\$target['quantity'] ?? ''", $current);
    }
}
