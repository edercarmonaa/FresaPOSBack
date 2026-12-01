<?php

namespace Tests\Integration;

use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Modules\Cash\Contracts\CashClosings;
use Modules\Cash\Http\Livewire\CashClosingPanel;
use Modules\Users\Contracts\IdentityAccess;
use Modules\Users\Contracts\UserAdministration;
use Modules\Users\Infrastructure\Persistence\Models\User;
use Tests\Support\ReconciliationSqlServerTestCase;

class CashSummaryDetailsSqlServerTest extends ReconciliationSqlServerTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::findOrFail($this->actor), 'web');
    }

    public function test_historical_summary_resolves_distinct_names_without_changing_persisted_receipt(): void
    {
        $users = app(UserAdministration::class);
        $employee = $users->create($this->actor, ['name' => 'Eder cierre', 'username' => 'summary.closer', 'password' => 'EmployeeInitial!123']);
        $users->assignRole($this->actor, $employee->id, 'cashier');
        app(IdentityAccess::class)->changePassword($employee->id, 'EmployeeInitial!123', 'EmployeeChanged!123');
        $receipt = app(CashClosings::class)->close($employee->id, $this->sessionId, '100.00', 'Verified count', (string) Str::uuid());
        $persisted = $this->database->table('cash_reconciliations')->value('summary');
        $users->setActive($this->actor, $employee->id, false);
        Livewire::test(CashClosingPanel::class)->call('showClosing', $this->sessionId)->assertHasNoErrors()
            ->assertSet('receipt.opened_by', $this->actor)->assertSet('receipt.closed_by', $employee->id)
            ->assertSee('Finance fixture')->assertSee('Eder cierre')
            ->assertSee(CarbonImmutable::parse($receipt['opened_at'])->utc()->format('Y-m-d H:i:s'))
            ->assertSee(CarbonImmutable::parse($receipt['closed_at'])->utc()->format('Y-m-d H:i:s'))
            ->call('showClosing', $this->sessionId)->assertHasNoErrors()->assertSee('Eder cierre');
        $this->assertSame($persisted, $this->database->table('cash_reconciliations')->value('summary'));
    }

    public function test_confirmed_and_recovered_summary_keeps_raw_ids_and_displays_names(): void
    {
        $panel = Livewire::test(CashClosingPanel::class)->call('beginClosing')->set('countedCash', '100.00')->set('observation', 'Verified count')->call('confirmClosing')
            ->assertHasNoErrors()->assertSet('receipt.opened_by', $this->actor)->assertSet('receipt.closed_by', $this->actor)->assertSee('Finance fixture');
        $persisted = $this->database->table('cash_reconciliations')->value('summary');
        $panel->call('queryClosing')->assertHasNoErrors()->assertSet('receipt.opened_by', $this->actor)->assertSet('receipt.closed_by', $this->actor)->assertSee('Finance fixture');
        $this->assertSame($persisted, $this->database->table('cash_reconciliations')->value('summary'));
        $this->assertSame(1, $this->database->table('cash_reconciliations')->count());
    }
}
