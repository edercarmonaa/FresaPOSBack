<?php

namespace Tests\Integration;

use Illuminate\Support\Facades\Auth;
use Illuminate\Testing\TestResponse;
use Modules\Sales\Application\SalesRevision;
use Modules\Sales\Contracts\SalesOperations;
use Modules\Users\Application\BootstrapAdministrator;
use Modules\Users\Contracts\IdentityAccess;
use Modules\Users\Contracts\UserAdministration;
use Modules\Users\Infrastructure\Persistence\Models\User;
use Tests\Support\SalesSqlServerTestCase;

class AdministrationWebTest extends SalesSqlServerTestCase
{
    private array $cookies = [];

    private string $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = app(BootstrapAdministrator::class)->create('Administrador QA', 'test.admin', 'Initial!123');
        app(IdentityAccess::class)->changePassword($this->admin, 'Initial!123', 'Updated!123');
    }

    private function web(string $method, string $url, array $data = []): TestResponse
    {
        Auth::forgetGuards();
        Auth::shouldUse('web');
        $response = $this->call($method, $url, $data, $this->cookies, [], ['HTTP_ACCEPT' => 'text/html']);
        foreach ($response->headers->getCookies() as $cookie) {
            $this->cookies[$cookie->getName()] = $cookie->getValue();
        }

        return $response;
    }

    public function test_employee_lifecycle_and_access_controls(): void
    {
        $this->web('POST', '/login', ['username' => 'test.admin', 'password' => 'Updated!123'])->assertRedirect(route('auth.account'));
        $this->web('GET', '/admin/users')->assertOk()->assertSee('Crear usuario');
        $this->web('POST', '/admin/users', ['name' => 'Ejemplo', 'username' => 'qa.employee', 'password' => 'Temporary!123', 'password_confirmation' => 'Temporary!123'])->assertRedirect();
        $id = User::where('username', 'qa.employee')->firstOrFail()->id;
        $path = '/admin/users/'.$id;
        $this->web('POST', $path.'/profile', ['name' => 'Empleado Dos', 'username' => 'qa.employee'])->assertRedirect();
        $this->web('POST', $path.'/assign', ['role' => 'waiter'])->assertRedirect();
        $this->web('GET', '/admin/users?role=waiter&status=1&q=Dos&sort=username&direction=desc')->assertOk()->assertSee('Empleado Dos')->assertDontSee('test.admin');
        $this->web('GET', $path)->assertOk()->assertSee('sales.view')->assertSee('Consultar ventas')->assertSee('Ver sesiones')->assertDontSee('Temporary!123');
        $this->web('GET', '/admin?employee='.$id)->assertOk()->assertSee('Empleado Dos');
        $this->web('POST', $path.'/password', ['password' => 'Changed!123', 'password_confirmation' => 'Changed!123'])->assertRedirect();
        $this->assertTrue(app(IdentityAccess::class)->verify('qa.employee', 'Changed!123')->mustChangePassword);
        foreach ([0, 1] as $active) {
            $this->web('POST', $path.'/status', compact('active'))->assertRedirect();
            $this->assertSame((bool) $active, User::findOrFail($id)->is_active);
        }
        $this->web('POST', '/admin/users/'.$this->admin.'/status', ['active' => 0])->assertSessionHasErrors();
        $this->assertTrue(User::findOrFail($this->admin)->is_active);
        $this->web('GET', '/admin/activity')->assertOk()->assertSee('password.changed')->assertDontSee('Changed!123');
        $this->web('GET', '/admin/roles?role=waiter')->assertOk()->assertSee('sales.view')->assertSee('Consultar ventas');
        $this->web('POST', '/admin/roles/waiter', ['reviewed' => 1, 'permissions' => ['tickets.view']])->assertRedirect();
        $this->assertSame(['tickets.view'], app(UserAdministration::class)->permissions($this->admin, $id));
    }

    public function test_delegation_cannot_grant_unowned_permissions_or_take_over_an_administrator(): void
    {
        $users = app(UserAdministration::class);
        $id = $users->create($this->admin, ['name' => 'Delegado', 'username' => 'qa.delegate', 'password' => 'Initial!123'])->id;
        $users->setRolePermissions($this->admin, 'waiter', ['users.view', 'users.roles.assign', 'roles.view', 'roles.permissions.manage', 'users.password.reset']);
        $users->assignRole($this->admin, $id, 'waiter');
        app(IdentityAccess::class)->changePassword($id, 'Initial!123', 'Updated!123');
        $this->web('POST', '/login', ['username' => 'qa.delegate', 'password' => 'Updated!123'])->assertRedirect(route('auth.account'));
        foreach (['/admin/activity', '/admin/tables'] as $path) {
            $this->web('GET', $path)->assertForbidden();
        }
        $this->web('POST', '/admin/users/'.$id.'/assign', ['role' => 'admin'])->assertForbidden();
        $this->web('POST', '/admin/users/'.$this->admin.'/password', ['password' => 'Changed!123', 'password_confirmation' => 'Changed!123'])->assertForbidden();
        $this->web('POST', '/admin/roles/waiter', ['reviewed' => 1, 'permissions' => ['settings.update']])->assertForbidden();
        $this->assertNotContains('settings.update', $users->permissions($this->admin, $id));
    }

    public function test_tables_are_searchable_and_stale_edits_are_rejected(): void
    {
        $this->web('POST', '/login', ['username' => 'test.admin', 'password' => 'Updated!123'])->assertRedirect();
        $this->web('POST', '/admin/tables', ['name' => 'Patio', 'position' => 2])->assertRedirect();
        $this->web('GET', '/admin/tables?q=Patio&sort=is_occupied&direction=asc')->assertOk()->assertSee('Patio')->assertSee('Disponible');
        $sales = app(SalesOperations::class);
        $table = $sales->tables($this->admin)->items[0];
        $data = ['name' => 'Patio 2', 'position' => 1, 'active' => 0, 'revision' => SalesRevision::of($table)];
        $this->web('POST', '/admin/tables/'.$table->id, $data)->assertRedirect();
        $this->web('POST', '/admin/tables/'.$table->id, ['active' => 1] + $data)->assertSessionHasErrors();
        $this->assertFalse($sales->table($this->admin, $table->id)->isActive);
        $this->web('GET', '/admin/tables?status=0')->assertOk()->assertSee('Patio 2')->assertSee('Fuera de servicio');
    }
}
