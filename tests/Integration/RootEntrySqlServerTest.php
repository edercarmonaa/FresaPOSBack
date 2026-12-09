<?php

namespace Tests\Integration;

use Illuminate\Support\Facades\Auth;
use Illuminate\Testing\TestResponse;
use Modules\Auth\Infrastructure\Models\AccessSession;
use Modules\Users\Application\BootstrapAdministrator;
use Modules\Users\Contracts\IdentityAccess;
use Modules\Users\Contracts\UserAdministration;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\AuthSqlServerTestCase;

class RootEntrySqlServerTest extends AuthSqlServerTestCase
{
    private array $cookies = [];

    private function web(string $method, string $uri, array $data = []): TestResponse
    {
        Auth::forgetGuards();
        Auth::shouldUse('web');
        $response = $this->call($method, $uri, $data, $this->cookies, [], ['HTTP_ACCEPT' => 'text/html']);
        foreach ($response->headers->getCookies() as $cookie) {
            $this->cookies[$cookie->getName()] = $cookie->getValue();
        }

        return $response;
    }

    private function administrator(bool $changePassword = true): string
    {
        $id = app(BootstrapAdministrator::class)->create('Root test admin', 'root.admin', 'RootInitial!123');
        if ($changePassword) {
            app(IdentityAccess::class)->changePassword($id, 'RootInitial!123', 'RootChanged!123');
        }

        return $id;
    }

    public function test_guest_root_redirects_once_to_login_without_external_target(): void
    {
        $this->web('GET', '/?redirect=https://example.invalid&next=//example.invalid')
            ->assertStatus(302)->assertRedirect(route('login'))->assertHeader('Cache-Control', 'no-store, private');
        $this->web('GET', '/login')->assertOk()->assertSee('wire:submit="login"', false);
        $this->assertSame(0, AccessSession::query()->count());
    }

    public static function roles(): array
    {
        return ['cashier' => ['cashier'], 'waiter' => ['waiter']];
    }

    #[DataProvider('roles')]
    public function test_operational_roles_keep_account_destination_and_restricted_admin(string $role): void
    {
        $admin = $this->administrator();
        $id = app(UserAdministration::class)->create($admin, ['name' => 'Root test employee', 'username' => 'root.employee', 'password' => 'EmployeeInitial!123'])->id;
        app(UserAdministration::class)->assignRole($admin, $id, $role);
        app(IdentityAccess::class)->changePassword($id, 'EmployeeInitial!123', 'EmployeeChanged!123');
        $this->web('POST', '/login', ['username' => 'root.employee', 'password' => 'EmployeeChanged!123'])->assertRedirect(route('auth.account'));
        $sessionId = session()->getId();
        $csrf = session()->token();
        $this->web('GET', '/')->assertRedirect(route('auth.account'));
        $this->assertSame($sessionId, session()->getId());
        $this->assertSame($csrf, session()->token());
        $this->web('GET', '/account')->assertOk()->assertSee('Root test employee');
        $this->web('GET', '/admin')->assertForbidden();
        $this->assertSame($id, (string) Auth::guard('web')->id());
    }

    public function test_admin_keeps_account_destination_and_no_redirect_loop(): void
    {
        $this->administrator();
        $this->web('POST', '/login', ['username' => 'root.admin', 'password' => 'RootChanged!123'])->assertRedirect(route('auth.account'));
        $this->web('GET', '/')->assertStatus(302)->assertRedirect(route('auth.account'));
        $this->web('GET', '/account')->assertOk()->assertSee('Root test admin');
        $this->web('GET', '/admin')->assertOk();
    }

    public function test_mandatory_password_change_is_enforced_by_existing_middleware(): void
    {
        $this->administrator(false);
        $this->web('POST', '/login', ['username' => 'root.admin', 'password' => 'RootInitial!123'])->assertRedirect(route('auth.password'));
        $this->web('GET', '/')->assertRedirect(route('auth.password'));
        $this->web('GET', '/auth/password')->assertOk();
        $this->web('GET', '/account')->assertRedirect(route('auth.password'));
    }

    public static function invalidSessions(): array
    {
        return ['expired' => ['expired'], 'revoked' => ['revoked']];
    }

    #[DataProvider('invalidSessions')]
    public function test_invalid_session_uses_existing_retirement_and_login_redirect(string $state): void
    {
        $this->administrator();
        $this->web('POST', '/login', ['username' => 'root.admin', 'password' => 'RootChanged!123']);
        $record = AccessSession::query()->firstOrFail();
        $record->update($state === 'expired' ? ['expires_at' => now()->subSecond()] : ['revoked_at' => now()]);
        $this->web('GET', '/')->assertRedirect(route('login'));
        $this->assertGuest('web');
        $this->assertNotNull($record->fresh()->revoked_at);
        $this->web('GET', '/login')->assertOk();
        $this->web('GET', '/account')->assertRedirect(route('login'));
    }

    public function test_authorized_terminal_and_switched_employee_survive_root_navigation(): void
    {
        $admin = $this->administrator();
        $employee = app(UserAdministration::class)->create($admin, ['name' => 'Root operational employee', 'username' => 'root.employee', 'password' => 'EmployeeInitial!123'])->id;
        app(UserAdministration::class)->assignRole($admin, $employee, 'cashier');
        app(IdentityAccess::class)->changePassword($employee, 'EmployeeInitial!123', 'EmployeeChanged!123');
        $this->web('POST', '/login', ['username' => 'root.employee', 'password' => 'EmployeeChanged!123']);
        $this->web('POST', '/auth/pin', ['current_password' => 'EmployeeChanged!123', 'pin' => '0042', 'pin_confirmation' => '0042'])->assertStatus(302);
        $this->web('POST', '/login', ['username' => 'root.admin', 'password' => 'RootChanged!123']);
        $this->web('POST', '/auth/terminal', ['current_password' => 'RootChanged!123'])->assertStatus(302);
        $this->web('POST', '/auth/employee', ['username' => 'root.employee', 'pin' => '0042'])->assertRedirect(route('auth.account'));
        $sessionId = session()->getId();
        $record = AccessSession::query()->where('session_hash', hash('sha256', $sessionId))->firstOrFail();
        $this->web('GET', '/')->assertRedirect(route('auth.account'));
        $this->assertSame($sessionId, session()->getId());
        $record->refresh();
        $this->assertSame($employee, $record->user_id);
        $this->assertSame($admin, $record->terminal_owner_id);
        $this->assertSame('pin', $record->getAttribute('auth_method'));
        $this->assertNull($record->revoked_at);
        $this->web('GET', '/account')->assertOk()->assertSee('Root operational employee');
        $this->web('GET', '/admin')->assertForbidden();
    }
}
