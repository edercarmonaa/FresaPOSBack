<?php

namespace Tests\Support;

use DOMDocument;
use DOMElement;
use DOMXPath;

/** Compara contratos funcionales independientemente de su ubicación visual. */
final class ReportRedesignContract
{
    public static function from(string $html): array
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $dom = new DOMXPath($document);
        $forms = [];
        foreach ($dom->query('//main//form') as $form) {
            $controls = [];
            $query = './/input | .//select | .//button';
            $nodes = iterator_to_array($dom->query($query, $form));
            if ($form->getAttribute('id') !== '') {
                $nodes = [...$nodes, ...iterator_to_array($dom->query('//main//select[@form="'.$form->getAttribute('id').'"]'))];
            }
            foreach ($nodes as $control) {
                $attributes = self::attributes($control, ['name', 'type', 'value', 'required', 'maxlength', 'selected', 'disabled', 'data-report-range', 'data-report-date']);
                $options = [];
                foreach ($dom->query('.//option', $control) as $option) {
                    $options[] = [self::attributes($option, ['value', 'selected', 'disabled']), self::text($option->textContent)];
                }
                $controls[] = [$control->nodeName, $attributes, $options, $control->nodeName === 'button' ? self::text($control->textContent) : ''];
            }
            sort($controls);
            $forms[] = [self::attributes($form, ['action', 'method']), $controls];
        }
        sort($forms);
        $links = [];
        foreach ($dom->query('//main//a') as $link) {
            $links[] = [self::attributes($link, ['href', 'aria-current']), self::text($link->textContent)];
        }
        sort($links);
        $metrics = [];
        $metricNodes = $dom->query('//main//*[@data-report-metric]');
        if ($metricNodes->length > 0) {
            foreach ($metricNodes as $metric) {
                $label = self::text($dom->query('.//dt', $metric)->item(0)->textContent);
                $value = self::text($dom->query('.//*[contains(concat(" ",normalize-space(@class)," ")," report-metric-value ")]', $metric)->item(0)->textContent);
                $metrics[] = [$label, ltrim($value, '$')];
            }
        } else {
            foreach ($dom->query('//main//dl[contains(concat(" ",normalize-space(@class)," ")," report-kpi ")]') as $metric) {
                $metrics[] = [self::text($dom->query('.//dt', $metric)->item(0)->textContent), self::text($dom->query('.//dd', $metric)->item(0)->textContent)];
            }
        }
        sort($metrics);
        $table = [];
        foreach ($dom->query('//main//table//*') as $node) {
            $attributes = [];
            foreach ($node->attributes as $attribute) {
                if ($attribute->name !== 'class') {
                    $attributes[$attribute->name] = $attribute->value;
                }
            }
            ksort($attributes);
            $table[] = [$node->nodeName, $attributes, in_array($node->nodeName, ['th', 'td', 'caption'], true) ? self::text($node->textContent) : ''];
        }
        $chart = [];
        foreach ($dom->query('//main//*[contains(concat(" ",normalize-space(@class)," ")," report-chart-row ") or contains(concat(" ",normalize-space(@class)," ")," report-chart-column ")]') as $row) {
            $rect = $dom->query('.//*[local-name()="rect"]', $row)->item(0);
            $column = str_contains($row->getAttribute('class'), 'report-chart-column');
            $chart[] = [self::text($dom->query('./span', $row)->item(0)->textContent), $rect->getAttribute($column ? 'height' : 'width'), self::text($dom->query('./strong', $row)->item(0)->textContent)];
        }
        $paragraph = $dom->query('//main/header/p[last()] | //main/header/div[1]/p[contains(@class,"report-context")]')->item(0);
        $context = [];
        if ($paragraph) {
            foreach ($dom->query('.//text()', $paragraph) as $text) {
                $context[] = $text->textContent;
            }
        }

        return compact('forms', 'links', 'metrics', 'table', 'chart') + ['context' => self::text(str_replace('·', ' ', implode(' ', $context)))];
    }

    private static function text(string $value): string
    {
        return trim(preg_replace('/\s+/u', ' ', $value));
    }

    private static function attributes(DOMElement $node, array $names): array
    {
        $result = [];
        foreach ($names as $name) {
            if ($node->hasAttribute($name)) {
                $result[$name] = in_array($name, ['disabled', 'required', 'selected'], true) ? true : $node->getAttribute($name);
            }
        }

        return $result;
    }
}
