<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Auth\Access\Gate as AccessGate;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Gate;
use Modules\Users\Infrastructure\Persistence\Models\User;
use Tests\TestCase;

class AccountNavigationPlacementTest extends TestCase
{
    public function test_account_is_unique_inside_administration_with_existing_visibility(): void
    {
        $user = new User;
        $user->forceFill(['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Navigation fixture', 'username' => 'navigation_fixture']);
        $this->actingAs($user, 'web');

        foreach (LayoutNavigationTest::permissionCases() as [$abilities]) {
            Gate::swap(new AccessGate($this->app, fn () => $user));
            Gate::before(fn ($user, string $ability) => in_array($ability, $abilities, true));

            foreach (['catalog.products', 'sales.pos', 'auth.account', 'auth.password'] as $routeName) {
                request()->setRouteResolver(fn () => (new Route('GET', '/', fn () => null))->name($routeName));
                $salesAccount = in_array('sales.view', $abilities, true) && in_array('catalog.products.view', $abilities, true);
                $catalogAccount = $routeName !== 'sales.pos' && (
                    in_array('catalog.categories.manage', $abilities, true) || (
                        in_array('catalog.products.view', $abilities, true) &&
                        count(array_intersect($abilities, ['catalog.products.create', 'catalog.products.update', 'catalog.products.deactivate', 'catalog.products.restore'])) > 0
                    )
                );
                $expected = (int) ($salesAccount || $catalogAccount);
                $dom = new DOMDocument;
                @$dom->loadHTML('<?xml encoding="UTF-8">'.view('layouts.partials.navigation')->render(), LIBXML_NONET);
                $xpath = new DOMXPath($dom);
                $query = '//a[@href="'.route('auth.account').'"]';

                $this->assertCount($expected, $xpath->query($query), $routeName.' / '.implode(',', $abilities));
                $this->assertCount($expected, $xpath->query('//div[@id="ui-nav-administration"]'.$query));
                if ($expected && $routeName === 'auth.account') {
                    $this->assertSame('page', $xpath->query($query)->item(0)->getAttribute('aria-current'));
                }
            }
        }
    }
}
