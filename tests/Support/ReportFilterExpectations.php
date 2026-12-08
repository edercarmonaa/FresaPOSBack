<?php

namespace Tests\Support;

use DOMDocument;
use DOMXPath;

/** Adaptación autorizada y limitada a filtros del HTML histórico. */
final class ReportFilterExpectations
{
    public static function html(string $legacy, array $filters): string
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$legacy, LIBXML_NONET);
        $xpath = new DOMXPath($document);
        foreach ($xpath->query('//text()[not(ancestor::script or ancestor::style)]') as $text) {
            $text->nodeValue = str_replace(['Ventas que usaron este método', 'Hoy / limpiar',
                'Hasta 366 días. Los identificadores permiten elegir exactamente empleado, sesión o versión histórica. El filtro de método conserva todos los pagos mixtos de las ventas seleccionadas.'],
                ['Tipo de pago', 'Limpiar', 'Hasta 366 días. Selecciona empleado, producto y categoría por su nombre. El tipo de pago incluye las ventas que usaron ese método, también en pagos mixtos.'], $text->nodeValue);
        }
        $form = $xpath->query('//form[contains(@class,"report-filters")]')->item(0);
        foreach (['employee_id' => 'Empleado', 'product_id' => 'Producto', 'category_id' => 'Categoría'] as $field => $label) {
            $input = $xpath->query('.//input[@name="'.$field.'"]', $form)->item(0);
            if (! $input) {
                continue;
            }
            $input->parentNode->firstChild->nodeValue = $label;
            $select = $document->createElement('select');
            $select->setAttribute('name', $field);
            $all = $document->createElement('option', 'Todos');
            $all->setAttribute('value', '');
            $select->appendChild($all);
            if (($filters[$field] ?? '') !== '') {
                $selected = $document->createElement('option', $label.' no disponible');
                $selected->setAttribute('value', $filters[$field]);
                $selected->setAttribute('selected', '');
                $select->appendChild($selected);
            }
            $input->parentNode->replaceChild($select, $input);
            $labelNode = $select->parentNode;
            $labelNode->parentNode->insertBefore($document->createTextNode(' '), $labelNode->nextSibling);
        }
        foreach ($xpath->query('.//input[@data-report-date]', $form) as $input) {
            $input->parentNode->setAttribute('data-report-date-field', '');
            if (($filters['range'] ?? 'custom') !== 'custom') {
                $input->setAttribute('disabled', '');
                $input->parentNode->setAttribute('hidden', '');
            }
        }

        return $document->saveHTML();
    }
}
