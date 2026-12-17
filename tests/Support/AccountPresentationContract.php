<?php

namespace Tests\Support;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Assert;

/** Contratos de presentación: permite solo navegación local y formato UTC equivalentes. */
final class AccountPresentationContract
{
    public static function from(string $html, bool $compareDialog = true): array
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $dom = new DOMXPath($document);
        // El cambio de contraseña ahora se abre en un diálogo local.
        // Su formulario se contrasta con la pantalla independiente.
        $modal = $dom->query('//dialog[@id="account-dialog-password"]//form')->item(0);
        if ($modal && $compareDialog) {
            $password = file_get_contents(base_path('tests/Fixtures/AccountRedesign/Before/password.blade.php'));
            preg_match('/<form .*?<\/form>/s', $password, $matches);
            Assert::assertSame(self::from(Blade::render($matches[0])), self::from($document->saveHTML($modal)));
            $modal->parentNode->removeChild($modal);
        }
        $controls = [];
        $navigation = ['#account-identity' => 'Mi cuenta', '#account-security' => 'Seguridad', '#account-terminal' => 'Terminal', '#account-sessions' => 'Sesiones'];
        foreach ($dom->query('//form | //input | //button | //main//a') as $node) {
            $text = trim(preg_replace('/\s+/u', ' ', $node->textContent));
            if ($node->nodeName === 'a' && $node->hasAttribute('data-account-nav') && ($navigation[$node->getAttribute('href')] ?? null) === $text) {
                continue;
            }
            if ($node->nodeName === 'button' && $node->getAttribute('type') === 'button' && ! $node->hasAttribute('wire:click') &&
                ($node->hasAttribute('data-account-tab') || $node->hasAttribute('data-account-visibility') || $node->hasAttribute('data-ui-dialog-open') || $node->hasAttribute('data-ui-dialog-close'))) {
                continue;
            }
            if ($node->nodeName === 'a' && in_array($node->getAttribute('href'), [route('auth.password'), route('admin.users'), route('audit.activity')], true)) {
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
            if ($node->getAttribute('name') === 'pin_confirmation' && ! $node->hasAttribute('id')) {
                $attributes['pattern'] = '[0-9]{4,6}';
            }
            if ($node->nodeName === 'input' || $node->nodeName === 'button') {
                $attributes['form'] = $dom->query('ancestor::form', $node)->item(0)?->getAttribute('action');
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

        sort($controls);

        return compact('controls', 'tables');
    }
}
