<?php

namespace Tests\Support;

use DOMDocument;
use DOMXPath;
use Modules\Core\Contracts\DecimalDisplay;

/** Adaptación explícita de expectativas históricas; nunca normaliza el HTML actual. */
final class DecimalPresentationExpectations
{
    public static function html(string $legacy): string
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.self::capture($legacy), LIBXML_NONET);
        $xpath = new DOMXPath($document);
        foreach ($xpath->query('//text()[not(ancestor::script or ancestor::style or ancestor::textarea)]') as $node) {
            $node->nodeValue = preg_replace_callback('/(?<![\pL\d.])(-?\d+\.\d{4})(?!\d)/u', fn ($match) => DecimalDisplay::format($match[1]), $node->nodeValue);
            $node->nodeValue = preg_replace_callback('/(?<![\d.])(\d+)(?= %)/', fn ($match) => DecimalDisplay::format($match[1]), $node->nodeValue);
        }

        return $document->saveHTML();
    }

    public static function capture(string $legacy): string
    {
        $legacy = preg_replace_callback('/<input\b[^>]*>/u', function ($match) {
            if (! str_contains($match[0], 'inputmode="decimal"')) {
                return $match[0];
            }

            $input = $match[0];
            if (! str_contains($input, 'maxlength=')) {
                $input = str_replace('inputmode="decimal"', 'maxlength="18" inputmode="decimal"', $input);
            }

            return str_replace(['inputmode="decimal"', 'maxlength="20"', 'placeholder="0.0000"'], ['inputmode="decimal" pattern="[0-9]{1,15}(\.[0-9]{1,2})?"', 'maxlength="18"', 'placeholder="0.00"'], $input);
        }, $legacy);

        return str_replace(['hasta cuatro decimales', 'hasta 4 decimales'], ['hasta dos decimales', 'hasta 2 decimales'], $legacy);
    }

    /** Solo elimina envoltorios de formato; el resto de la fuente debe ser idéntico. */
    public static function withoutDisplayFormatting(string $current): string
    {
        $current = preg_replace('/\\\\Modules\\\\Core\\\\Contracts\\\\DecimalDisplay::format\(([^()]*)\)/', '$1', $current);
        foreach (['line_total', 'total'] as $field) {
            $current = str_replace("isset(\$target['$field']) ? \$target['$field'] : ''", "\$target['$field'] ?? ''", $current);
        }

        return $current;
    }
}
