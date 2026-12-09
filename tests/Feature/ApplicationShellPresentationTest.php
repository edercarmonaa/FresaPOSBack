<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Auth\Access\Gate as AccessGate;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Modules\Users\Infrastructure\Persistence\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ApplicationShellPresentationTest extends TestCase
{
    public static function contexts(): array
    {
        $cases = [];
        foreach (LayoutNavigationTest::permissionCases() as $permissions => [$abilities]) {
            foreach (['sales.pos', 'cash.desk', 'catalog.products', 'catalog.categories', 'auth.account', 'auth.password', 'auth.admin', 'sales.reasons', 'reports.index', 'reports.show'] as $route) {
                $cases[$permissions.' / '.$route] = [$abilities, $route];
            }
        }

        return $cases;
    }

    #[DataProvider('contexts')]
    public function test_shell_retains_authorized_destinations_identity_and_logout(array $abilities, string $routeName): void
    {
        config(['database.default' => 'shell_without_database', 'database.connections' => []]);
        session()->put('_token', 'shell-test-csrf');
        $user = new User;
        $user->forceFill(['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Nombre recibido <img src=x onerror=bad()>', 'username' => 'shell_fixture']);
        $this->actingAs($user, 'web');
        Gate::swap(new AccessGate($this->app, fn () => $user));
        Gate::before(fn ($user, string $ability) => in_array($ability, $abilities, true));
        $route = (new Route('GET', 'reports/{report?}', fn () => null))->name($routeName);
        $route->bind(Request::create('/reports/sales'));
        request()->setRouteResolver(fn () => $route);
        view()->addNamespace('shell_reference', base_path('tests/Fixtures/ApplicationShell/Before'));
        $before = str_replace("@include('layouts.partials.header')", "@include('shell_reference::header')", file_get_contents(base_path('tests/Fixtures/ApplicationShell/Before/app.blade.php')));
        $old = $this->dom(Blade::render($before));
        $html = view('layouts.app')->render();
        $new = $this->dom($html);

        $this->assertSame($this->links($old), $this->links($new));
        $this->assertCount(1, $new->query('//header[@id="ui-app-header"]'));
        $this->assertCount(1, $new->query('//main[@id="ui-main"]'));
        $this->assertCount(0, $new->query('//img | //header//script'));
        $this->assertStringContainsString(e($user->name), $html);
        $forms = $new->query('//form[@class="ui-header-logout"]');
        $this->assertCount(1, $forms);
        $form = $forms->item(0);
        $this->assertSame('POST', $form->getAttribute('method'));
        $this->assertSame(route('auth.web.logout'), $form->getAttribute('action'));
        $this->assertSame(csrf_token(), $new->query('.//input[@name="_token"]', $form)->item(0)->getAttribute('value'));
        $this->assertCount(1, $new->query('.//button[@type="submit"][@aria-label="Cerrar sesión"]', $form));
        $this->assertCount(1, $new->query('//select[@data-ui-theme-select]'));
        $this->assertSame(['auto', 'light', 'dark'], array_map(fn ($option) => $option->getAttribute('value'), iterator_to_array($new->query('//select[@data-ui-theme-select]/option'))));
        $this->assertCount(1, $new->query('//*[@id="ui-preferences"]'));
        $this->assertCount(5, $new->query('//*[@id="ui-preferences"]//select[@data-ui-preference]'));
        $ids = array_map(fn ($node) => $node->getAttribute('id'), iterator_to_array($new->query('//*[@id]')));
        $this->assertSame($ids, array_values(array_unique($ids)));
        $this->assertCount(0, $new->query('//*[@role="menu" or @role="menuitem"]'));
        $this->assertCount(0, $new->query('//details[contains(@class,"ui-nav-group")][@open]'));
    }

    public function test_guest_has_appearance_but_no_identity_logout_or_private_navigation(): void
    {
        config(['database.default' => 'shell_without_database', 'database.connections' => []]);
        $dom = $this->dom(view('layouts.app')->render());
        $this->assertCount(0, $dom->query('//*[@data-ui-user-menu] | //form[@class="ui-header-logout"] | //*[@id="ui-navigation"]'));
        $this->assertCount(1, $dom->query('//*[@data-ui-appearance]//select[@data-ui-theme-select]'));
        $this->assertCount(1, $dom->query('//a[@class="ui-brand"][@href="'.url('/').'"]'));
    }

    private function dom(string $html): DOMXPath
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);

        return new DOMXPath($document);
    }

    private function links(DOMXPath $dom): array
    {
        $links = [];
        foreach ($dom->query('//a') as $node) {
            $links[] = [$node->getAttribute('href'), $node->getAttribute('aria-current'), trim(preg_replace('/\s+/u', ' ', $node->textContent))];
        }
        sort($links);

        return $links;
    }
}
