<?php

namespace Tests\Support;

use DOMDocument;
use DOMXPath;

/** Contratos de presentación: permite solo navegación local y formato UTC equivalentes. */
final class AccountPresentationContract
{
    public static function from(string $html): array
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $dom = new DOMXPath($document);
        $controls = [];
        $navigation = ['#account-identity' => 'Mi cuenta', '#account-security' => 'Seguridad', '#account-terminal' => 'Terminal', '#account-sessions' => 'Sesiones'];
        foreach ($dom->query('//form | //input | //button | //main//a') as $node) {
            $text = trim(preg_replace('/\s+/u', ' ', $node->textContent));
            if ($node->nodeName === 'a' && $node->hasAttribute('data-account-nav') && ($navigation[$node->getAttribute('href')] ?? null) === $text) {
                continue;
            }
            $attributes = [];
            foreach ($node->attributes as $attribute) {
                if (in_array($attribute->name, ['href', 'name', 'action', 'method', 'value', 'autocomplete', 'inputmode', 'pattern', 'maxlength', 'required', 'disabled'], true) || str_starts_with($attribute->name, 'wire:')) {
                    $attributes[$attribute->name] = $attribute->value;
                }
            }
            if (in_array($node->nodeName, ['button', 'input'], true)) {
                $attributes['type'] = $node->getAttribute('type') ?: ($node->nodeName === 'input' ? 'text' : ($node->hasAttribute('wire:click') ? 'button' : 'submit'));
            }
            if (in_array($node->nodeName, ['a', 'button'], true)) {
                $attributes['text'] = $text;
            }
            ksort($attributes);
            $controls[] = [$node->nodeName, $attributes];
        }
        foreach (iterator_to_array($dom->query('//time[@datetime]')) as $time) {
            $time->parentNode->replaceChild($document->createTextNode($time->getAttribute('datetime')), $time);
        }
        $tables = [];
        foreach ($dom->query('//table/tr | //table/thead/tr | //table/tbody/tr') as $row) {
            $cells = [];
            foreach ($dom->query('./th | ./td', $row) as $cell) {
                // The historical thead uses implicit column headers; current views make that scope explicit.
                $scope = $cell->getAttribute('scope');
                if ($scope === '' && $cell->nodeName === 'th' && $row->parentNode->nodeName === 'thead') {
                    $scope = 'col';
                }
                $cells[] = [$cell->nodeName, $scope, $cell->getAttribute('colspan'), trim(preg_replace('/\s+/u', ' ', $cell->textContent))];
            }
            $tables[] = [$row->getAttribute('wire:key'), $cells];
        }

        return compact('controls', 'tables');
    }
}
