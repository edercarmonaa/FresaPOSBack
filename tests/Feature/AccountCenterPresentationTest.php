<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Auth\Access\Gate as AccessGate;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Modules\Users\Infrastructure\Persistence\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\AccountRedesign\AccountFixture;
use Tests\Support\AccountPresentationContract;
use Tests\TestCase;

class AccountCenterPresentationTest extends TestCase
{
    public static function cases(): array
    {
        $cases = [];
        foreach (['account', 'password', 'livewire-sessions'] as $view) {
            foreach (AccountFixture::STATES as $state) {
                if ($view === 'account' && $state === 'unavailable') {
                    continue;
                }
                foreach ([[], ['users.view'], ['cash.open'], ['users.status'], ['users.view', 'cash.open', 'users.status']] as $permissions) {
                    $cases[$view.' '.$state.' '.implode(',', $permissions)] = [$view, $state, $permissions];
                }
            }
        }

        return $cases;
    }

    #[DataProvider('cases')]
    public function test_every_form_action_field_csrf_wire_contract_table_and_permission_is_preserved(string $view, string $state, array $permissions): void
    {
        $this->permissions($permissions);
        $values = AccountFixture::make($state);
        $before = $this->renderBefore($view, $values);
        $after = $this->renderCurrent($view, $values);
        $this->assertSame(AccountPresentationContract::from($before), AccountPresentationContract::from($after));
        $this->assertStringNotContainsString('<script>bad()', $after);
        $this->assertStringNotContainsString('<img src=x', $after);
        $dom = $this->dom($after);
        $this->assertSame(0, $dom->query('//input[@type="password"]/@value')->length);
        $this->assertSame(0, $dom->query('//form//form')->length);
    }

    public function test_identity_roles_and_administrative_link_do_not_replace_the_active_employee(): void
    {
        $user = new User;
        $user->forceFill(['id' => 'qa-user', 'name' => 'Usuario autenticado de prueba', 'username' => 'qa']);
        $this->actingAs($user, 'web');
        $this->permissions(['users.view']);
        $values = AccountFixture::make();
        $html = $this->renderCurrent('account', $values);
        $dom = $this->dom($html);
        $identity = $dom->query('//*[@id="account-identity-panel"]')->item(0);
        $this->assertStringContainsString('Ana Carmona', $identity->textContent);
        $this->assertStringContainsString('ana.fixture', $identity->textContent);
        $this->assertStringNotContainsString('Usuario autenticado de prueba', $identity->textContent);
        foreach ($values['identity']->roles as $role) {
            $this->assertStringContainsString($role, $identity->textContent);
        }
        $this->assertSame(4, $dom->query('//*[@data-account-tab]')->length);
        $this->assertStringNotContainsString('Sesión actual', $html);
        $this->assertStringNotContainsString('PIN habilitado', $html);
        $this->assertStringNotContainsString('Terminal autorizada', $html);
    }

    public function test_credential_errors_are_associated_inside_dialogs_without_repopulating_secrets(): void
    {
        $this->permissions(['cash.open']);
        session()->flashInput(['current_password' => 'do-not-render-sensitive-input', 'pin' => 'do-not-render-sensitive-input']);
        $html = $this->renderCurrent('account', AccountFixture::make('errors'));
        $dom = $this->dom($html);
        $this->assertSame(5, $dom->query('//dialog//form[@data-account-operation]')->length);
        $this->assertSame(0, $dom->query('//dialog//input[@type="password"][@value]')->length);
        $this->assertStringNotContainsString('do-not-render-sensitive-input', $html);
        $this->assertGreaterThan(0, $dom->query('//*[@role="alert"]')->length);
    }

    public function test_dates_keep_utc_microseconds_original_value_and_server_states(): void
    {
        $values = AccountFixture::make();
        $dom = $this->dom($this->renderCurrent('livewire-sessions', $values));
        $times = iterator_to_array($dom->query('//time[@datetime]'));
        $expected = [];
        foreach ($values['sessions'] as $row) {
            foreach (['created_at', 'last_activity_at', 'expires_at'] as $key) {
                $expected[] = $row[$key];
            }
        }
        $this->assertSame($expected, array_map(fn ($time) => $time->getAttribute('datetime'), $times));
        foreach ($times as $index => $time) {
            $this->assertStringContainsString($expected[$index], $time->textContent);
            $this->assertStringContainsString(substr($expected[$index], 11, 8).' UTC', $time->textContent);
        }
        $this->assertSame(1, $dom->query('//button[starts-with(@*[name()="wire:click"],"revoke(")]')->length);
        $this->assertSame(['Activo', 'Expirado', 'Revocado'], array_map(fn ($state) => trim($state->textContent), iterator_to_array($dom->query('//*[contains(@class,"account-state--")]'))));
    }

    public function test_contract_detects_security_mutations(): void
    {
        $this->permissions(['cash.open', 'users.status']);
        $html = $this->renderCurrent('account', AccountFixture::make());
        $contract = AccountPresentationContract::from($html, false);
        foreach (['[0-9]{4,6}' => '[0-9]{6}', 'current-password' => 'off', '/auth/pin' => '/auth/employee', 'type="password"' => 'type="text"'] as $from => $to) {
            $changed = str_replace($from, $to, $html);
            $this->assertNotSame($html, $changed);
            $this->assertNotSame($contract, AccountPresentationContract::from($changed, false));
        }
        $html = $this->renderCurrent('livewire-sessions', AccountFixture::make());
        $this->assertNotSame(AccountPresentationContract::from($html), AccountPresentationContract::from(str_replace('¿Revocar este acceso?', 'Sin confirmación', $html)));
    }

    public function test_errors_are_focusable_and_associated_without_adding_validation_rules(): void
    {
        foreach (['account' => 'account-errors', 'password' => 'password-errors'] as $view => $id) {
            $dom = $this->dom($this->renderCurrent($view, AccountFixture::make('errors')));
            $this->assertSame(1, $dom->query('//*[@id="'.$id.'"][@role="alert"][@tabindex="-1"][@autofocus]')->length);
            foreach ($dom->query('//input[@name="current_password"]') as $input) {
                $this->assertSame('true', $input->getAttribute('aria-invalid'));
                $this->assertSame($input->getAttribute('id').'-error', $input->getAttribute('aria-describedby'));
                $this->assertNotNull($dom->document->getElementById($input->getAttribute('aria-describedby')));
            }
        }
    }

    private function permissions(array $permissions): void
    {
        Gate::swap(new AccessGate($this->app, fn () => new User));
        Gate::before(fn ($user, string $ability) => in_array($ability, $permissions, true));
    }

    private function renderBefore(string $view, array $values): string
    {
        return Blade::render(str_replace('<livewire:auth.sessions />', '', file_get_contents(base_path('tests/Fixtures/AccountRedesign/Before/'.$view.'.blade.php'))), $values);
    }

    private function renderCurrent(string $view, array $values): string
    {
        return Blade::render(str_replace('<livewire:auth.sessions />', '', file_get_contents(base_path('Modules/Auth/resources/views/'.$view.'.blade.php'))), $values);
    }

    private function dom(string $html): DOMXPath
    {
        $dom = new DOMDocument;
        @$dom->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);

        return new DOMXPath($dom);
    }
}
