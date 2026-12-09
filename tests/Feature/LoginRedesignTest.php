<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Modules\Users\Infrastructure\Persistence\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\AccountPresentationContract;
use Tests\TestCase;

class LoginRedesignTest extends TestCase
{
    public function test_root_uses_temporary_local_redirect_and_login_keeps_native_form(): void
    {
        $this->get('/?next=https://example.invalid')->assertStatus(302)->assertRedirect(route('login'))
            ->assertHeader('Cache-Control', 'no-store, private');
        $this->get('/login')->assertOk()->assertSee('wire:submit="login"', false)
            ->assertSee('method="POST"', false)->assertSee('action="'.route('auth.web.login').'"', false)
            ->assertSee('name="_token"', false)->assertDontSee('Entorno base del monolito modular.');
        $this->get('/up')->assertOk();
        $this->post('/')->assertStatus(405);
    }

    public static function errors(): array
    {
        return ['none' => [[]], 'username' => [['username' => 'No fue posible verificar las credenciales.']],
            'password' => [['password' => 'El campo contraseña es obligatorio.']],
            'both' => [['username' => 'No fue posible verificar las credenciales.', 'password' => 'El campo contraseña es obligatorio.']],
            'escaped' => [['username' => '<script>bad()</script>', 'password' => str_repeat('Mensaje extenso de validación. ', 20)]]];
    }

    #[DataProvider('errors')]
    public function test_login_fields_messages_and_security_contract_remain_identical(array $messages): void
    {
        session()->put('_token', 'login-redesign-test-csrf');
        $errors = (new ViewErrorBag)->put('default', new MessageBag($messages));
        $old = Blade::render(file_get_contents(base_path('tests/Fixtures/LoginRedesign/Before/livewire-login.blade.php')), compact('errors'));
        $new = view('auth::livewire-login', compact('errors'))->render();
        $this->assertSame(AccountPresentationContract::from($old), AccountPresentationContract::from($new));
        $dom = $this->dom($new);
        $this->assertCount(0, $dom->query('//script | //input[@type="password"]/@value'));
        foreach (['username', 'password'] as $field) {
            $input = $dom->query('//input[@name="'.$field.'"]')->item(0);
            $this->assertSame(isset($messages[$field]) ? 'true' : 'false', $input->getAttribute('aria-invalid'));
            $this->assertCount(1, $dom->query('//label[@for="'.$field.'"]'));
            if (isset($messages[$field])) {
                $id = $input->getAttribute('aria-describedby');
                $this->assertSame($messages[$field], $dom->query('//*[@id="'.$id.'"]')->item(0)->textContent);
            }
        }
    }

    public function test_public_login_never_renders_authenticated_identity_or_navigation_and_keeps_session(): void
    {
        config(['database.default' => 'login_without_database', 'database.connections' => []]);
        $user = new User;
        $user->forceFill(['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'Private user identity', 'username' => 'private.fixture']);
        $this->actingAs($user, 'web');
        $response = $this->get('/login')->assertOk()->assertDontSee('Private user identity')
            ->assertDontSee('id="ui-navigation"', false)->assertDontSee('ui-header-logout', false)
            ->assertDontSee('data-ui-user-menu', false)->assertSee('Bienvenido');
        $dom = $this->dom($response->getContent());
        $this->assertCount(0, $dom->query('//main//a'));
        $this->assertCount(1, $dom->query('//form[@*[name()="wire:submit"]="login"]'));
        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_preferences_keep_all_original_values_actions_and_no_extra_submitted_fields(): void
    {
        $old = $this->dom(Blade::render(file_get_contents(base_path('tests/Fixtures/LoginRedesign/Before/preferences.blade.php'))));
        $new = $this->dom(view('layouts.partials.preferences')->render());
        $selects = fn (DOMXPath $dom) => array_map(fn ($select) => [$select->getAttribute('id'), $select->getAttribute('data-ui-preference'), $select->hasAttribute('disabled'),
            array_map(fn ($option) => [$option->getAttribute('value'), trim($option->textContent)], iterator_to_array($dom->query('./option', $select)))], iterator_to_array($dom->query('//select[@data-ui-preference]')));
        $this->assertSame($selects($old), $selects($new));
        $this->assertCount(0, $new->query('//form | //input | //button[@type="submit"]'));
        $this->assertCount(3, $new->query('//button[@data-ui-theme-option][@type="button"][@aria-pressed="false"]'));
        $this->assertCount(2, $new->query('//button[@data-ui-close-preferences][@type="button"]'));
        $this->assertCount(1, $new->query('//button[@data-ui-reset-preferences][@type="button"]'));
        $this->assertCount(1, $new->query('//dialog[@id="ui-preferences"][@aria-labelledby="ui-preferences-title"]'));
        $ids = array_map(fn ($node) => $node->getAttribute('id'), iterator_to_array($new->query('//*[@id]')));
        $this->assertSame($ids, array_values(array_unique($ids)));
    }

    private function dom(string $html): DOMXPath
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);

        return new DOMXPath($document);
    }
}
