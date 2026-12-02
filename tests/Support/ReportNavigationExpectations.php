<?php

namespace Tests\Support;

use DOMDocument;
use DOMXPath;

/** Adaptación autorizada de la navegación histórica; nunca transforma la vista actual. */
final class ReportNavigationExpectations
{
    public static function html(string $legacy, string $report): string
    {
        $sales = ['sales' => 'Ventas', 'products' => 'Productos más vendidos', 'payments' => 'Métodos de pago'];
        $cash = ['cash-movements' => 'Movimientos de efectivo', 'cash-sessions' => 'Sesiones Cash',
            'cash-reconciliations' => 'Arqueos y cierres', 'discounts' => 'Descuentos', 'corrections' => 'Correcciones'];
        $tabs = isset($sales[$report]) ? $sales : $cash;
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$legacy, LIBXML_NONET);
        $xpath = new DOMXPath($document);
        $nav = $xpath->query('//main//nav[@aria-label="Elegir reporte"]')->item(0);
        if ($report === 'summary') {
            $nav->parentNode->removeChild($nav);
        } else {
            $nav->setAttribute('aria-label', isset($sales[$report]) ? 'Reportes de Ventas' : 'Reportes de Caja');
            foreach (iterator_to_array($nav->getElementsByTagName('a')) as $link) {
                $key = basename(parse_url($link->getAttribute('href'), PHP_URL_PATH));
                if (! isset($tabs[$key])) {
                    $link->parentNode->removeChild($link);
                } else {
                    $link->nodeValue = $tabs[$key];
                    $link->parentNode->insertBefore($document->createTextNode(' '), $link->nextSibling);
                }
            }
        }

        return $document->saveHTML();
    }
}
