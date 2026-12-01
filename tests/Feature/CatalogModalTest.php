<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Auth\Access\Gate as AccessGate;
use Illuminate\Support\Facades\Gate;
use Modules\Users\Infrastructure\Persistence\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\UI07A\FixtureData;
use Tests\TestCase;

class CatalogModalTest extends TestCase
{
    public static function forms(): array
    {
        return [
            ['products', 'create', true], ['products', 'edit', true],
            ['products', 'create', false], ['products', 'edit', false],
            ['categories', 'create', true], ['categories', 'edit', true],
        ];
    }

    #[DataProvider('forms')]
    public function test_create_and_edit_forms_are_in_a_dialog_with_errors_and_original_actions(string $kind, string $state, bool $canUpdate): void
    {
        $user = new User;
        $this->actingAs($user, 'web');
        Gate::swap(new AccessGate($this->app, fn () => $user));
        Gate::before(fn ($user, string $ability) => $ability !== 'catalog.products.update' || $canUpdate);
        $html = view('catalog::livewire-'.$kind, FixtureData::make($state))->render();
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $xpath = new DOMXPath($document);
        $this->assertCount(1, $xpath->query('//dialog[@data-catalog-dialog and not(@open) and @aria-labelledby="catalog-form-title"]'));
        $this->assertCount(1, $xpath->query('//dialog//form[@*[name()="wire:submit"]="save"]'));
        $this->assertCount(0, $xpath->query('//form[@*[name()="wire:submit"]="save" and not(ancestor::dialog)]'));
        $this->assertSame(match ($kind.'-'.$state) {
            'products-create' => 'Nuevo producto', 'products-edit' => 'Editar producto',
            'categories-create' => 'Nueva categoría', default => 'Editar categoría',
        }, $document->getElementById('catalog-form-title')->textContent);
        $this->assertCount(1, $xpath->query('//dialog//button[@type="submit"]'));
        $this->assertCount(1, $xpath->query('//dialog//button[@type="button" and @*[name()="wire:click"]="closeForm"]'));
        $this->assertCount((int) ($state === 'edit'), $xpath->query('//dialog//*[@data-catalog-modal-errors and @role="alert"]'));
        if ($state === 'edit') {
            $this->assertStringContainsString('Revisa el nombre de muestra.', $xpath->query('//dialog//*[@data-catalog-modal-errors]')->item(0)->textContent);
        }
        if ($kind === 'products') {
            $this->assertCount(0, $xpath->query('//dialog//*[@id="product-category-search"]'));
            $this->assertCount(1, $xpath->query('//dialog//select[@id="product-category" and @*[name()="wire:model"]="categoryId"]'));
            $this->assertCount(1, $xpath->query('//input[@*[name()="wire:model.live.debounce.350ms"]="categorySearch" and not(ancestor::dialog)]'));
            $this->assertCount((int) $canUpdate, $xpath->query('//dialog//input[@type="file" and @id="product-image"]'));
            $this->assertSame('[0-9]{1,15}(\.[0-9]{1,2})?', $document->getElementById('product-price')->getAttribute('pattern'));
        }
    }

    public function test_listings_do_not_render_dialogs_before_a_form_is_opened(): void
    {
        $user = new User;
        $this->actingAs($user, 'web');
        Gate::swap(new AccessGate($this->app, fn () => $user));
        Gate::before(fn () => true);
        foreach (['products', 'categories'] as $kind) {
            $this->assertStringNotContainsString('<dialog', view('catalog::livewire-'.$kind, FixtureData::make())->render());
        }
    }
}
