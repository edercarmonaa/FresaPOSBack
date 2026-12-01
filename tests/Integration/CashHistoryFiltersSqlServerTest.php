<?php

namespace Tests\Integration;

use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Modules\Cash\Contracts\CashClosings;
use Modules\Cash\Contracts\CashOperations;
use Modules\Cash\Http\Livewire\CashClosingPanel;
use Modules\Users\Contracts\IdentityAccess;
use Modules\Users\Contracts\UserAdministration;
use Modules\Users\Infrastructure\Persistence\Models\User;
use Tests\Support\ReconciliationSqlServerTestCase;

class CashHistoryFiltersSqlServerTest extends ReconciliationSqlServerTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::findOrFail($this->actor), 'web');
    }

    public function test_named_options_include_historical_users_and_filters_combine_and_clear(): void
    {
        $closings = app(CashClosings::class);
        $register = app(CashOperations::class)->registers($this->actor)[0];
        $this->assertSame([], $closings->filterOptions($this->actor)['users']);
        $this->closeCount();
        $users = app(UserAdministration::class);
        $employee = $users->create($this->actor, ['name' => 'Ana cierre', 'username' => 'cash.filter', 'password' => 'EmployeeInitial!123']);
        $users->assignRole($this->actor, $employee->id, 'cashier');
        app(IdentityAccess::class)->changePassword($employee->id, 'EmployeeInitial!123', 'EmployeeChanged!123');
        $session = app(CashOperations::class)->open($this->actor, $register->id, '0', 'filter-second-session');
        $receipt = $closings->close($employee->id, $session->id, '0', 'Second closing', (string) Str::uuid());
        $users->setActive($this->actor, $employee->id, false);
        $options = $closings->filterOptions($this->actor);
        $this->assertSame([$employee->id, $this->actor], array_column($options['users'], 'id'));
        $this->assertSame(['Ana cierre', 'Finance fixture'], array_column($options['users'], 'name'));
        $this->assertSame([['id' => $register->id, 'name' => $register->name]], $options['registers']);
        $date = CarbonImmutable::parse($receipt['closed_at'])->utc()->format('Y-m-d');
        $panel = Livewire::test(CashClosingPanel::class)->set('date', $date)->set('closedBy', $employee->id)->set('registerId', $register->id)
            ->set('page', 2)->call('filterHistory')->assertHasNoErrors()->assertSet('page', 1)
            ->assertViewHas('history', fn ($history) => $history['total'] === 1 && $history['items'][0]['closed_by'] === $employee->id)
            ->assertSee('Ana cierre')->assertSee($register->name);
        $panel->set('date', CarbonImmutable::parse($date)->subDay()->format('Y-m-d'))->call('filterHistory')->assertViewHas('history', fn ($history) => $history['total'] === 0);
        $panel->set('historyStatus', 'open')->call('clearFilters')->assertSet('date', '')->assertSet('closedBy', '')->assertSet('registerId', '')
            ->assertSet('historyStatus', 'closed')->assertSet('page', 1)->assertViewHas('history', fn ($history) => $history['total'] === 2);
        $this->assertSame(2, $this->database->table('cash_reconciliations')->count());
    }

    public function test_clearing_filters_preserves_the_blind_count_and_its_intention(): void
    {
        $panel = Livewire::test(CashClosingPanel::class)->call('beginClosing');
        $key = $panel->get('key');
        $panel->set('countedCash', '99.00')->set('observation', 'Unconfirmed count')->set('date', 'invalid-date')->call('filterHistory')->assertHasErrors('date');
        $panel->call('clearFilters')->assertHasNoErrors()->assertSet('countedCash', '99.00')->assertSet('observation', 'Unconfirmed count')
            ->assertSet('formOpen', true)->assertSet('key', $key)->assertSet('submitted', false)->assertSet('receipt', []);
        $this->assertSame(0, $this->database->table('cash_reconciliations')->count());
        $this->assertSame('100.0000', $this->funds()['expected_cash']);
    }

    public function test_options_require_the_existing_cash_closings_permission(): void
    {
        $users = app(UserAdministration::class);
        $employee = $users->create($this->actor, ['name' => 'Waiter filter', 'username' => 'filter.denied', 'password' => 'EmployeeInitial!123']);
        $users->assignRole($this->actor, $employee->id, 'waiter');
        app(IdentityAccess::class)->changePassword($employee->id, 'EmployeeInitial!123', 'EmployeeChanged!123');
        $this->expectException(AuthorizationException::class);
        app(CashClosings::class)->filterOptions($employee->id);
    }
}
