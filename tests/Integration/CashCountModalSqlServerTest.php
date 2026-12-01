<?php

namespace Tests\Integration;

use Livewire\Livewire;
use Modules\Cash\Http\Livewire\CashClosingPanel;
use Modules\Cash\Http\Livewire\CashDesk;
use Modules\Cash\Http\Livewire\CashMovementsPanel;
use Modules\Core\Contracts\OperationIntent;
use Modules\Core\Infrastructure\Persistence\SqlOperationLock;
use Modules\Users\Infrastructure\Persistence\Models\User;
use Tests\Support\ReconciliationSqlServerTestCase;
use Tests\Support\TestDatabaseGuard;

class CashCountModalSqlServerTest extends ReconciliationSqlServerTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::findOrFail($this->actor), 'web');
    }

    public function test_cancel_clears_capture_without_closing_the_session(): void
    {
        Livewire::test(CashClosingPanel::class)->call('beginClosing')->assertDispatched('cash-count-started')
            ->set('countedCash', '99.00')->set('observation', 'Cancelled count')->call('cancelClosing')
            ->assertHasNoErrors()->assertSet('countedCash', '')->assertSet('observation', '')->assertSet('formOpen', false)
            ->assertDispatched('cash-count-cancelled')->call('beginClosing')->assertSet('countedCash', '')->assertSet('observation', '')->assertSet('formOpen', true);
        $this->assertSame(0, $this->database->table('cash_reconciliations')->count());
        $this->assertSame('100.0000', $this->funds()['expected_cash']);
        Livewire::test(CashDesk::class)->call('beginBlindCount')->assertSet('counting', true)->call('cancelBlindCount')->assertSet('counting', false);
    }

    public function test_confirm_clears_capture_and_repeated_calls_do_not_close_twice(): void
    {
        $panel = Livewire::test(CashClosingPanel::class)->call('beginClosing');
        $key = $panel->get('key');
        $panel->set('countedCash', '100.00')->set('observation', 'Verified count')->call('confirmClosing')
            ->assertHasNoErrors()->assertSet('countedCash', '')->assertSet('observation', '')->assertSet('formOpen', false)
            ->assertSet('key', $key)->assertDispatched('cash-session-closed')->call('confirmClosing')->assertHasNoErrors();
        $this->assertSame(1, $this->database->table('cash_reconciliations')->count());
        $panel->set('countedCash', '1.00')->set('observation', 'Stale draft')->call('queryClosing')->assertSet('countedCash', '')->assertSet('observation', '');
    }

    public function test_pending_cancel_preserves_capture_and_original_key_for_recovery(): void
    {
        $panel = Livewire::test(CashClosingPanel::class)->call('beginClosing');
        $key = $panel->get('key');
        config(['database.connections.count_hold' => config('database.connections.sqlsrv_testing')]);
        $holding = app('db')->connection('count_hold');
        TestDatabaseGuard::assertConnected($holding);
        $locks = app(SqlOperationLock::class);
        $resource = $locks->resource(OperationIntent::context($this->actor), $key);
        $this->assertTrue($locks->acquire($holding->getPdo(), $resource));
        try {
            $panel->set('countedCash', '100.00')->set('observation', 'Pending count')->call('confirmClosing')->assertSet('pending', true)
                ->call('cancelClosing')->assertSet('countedCash', '100.00')->assertSet('observation', 'Pending count')->assertSet('key', $key)
                ->assertSet('formOpen', true)->assertNotDispatched('cash-count-cancelled');
        } finally {
            $locks->release($holding->getPdo(), $resource);
            app('db')->purge('count_hold');
        }
        $panel->call('queryClosing')->call('confirmClosing')->assertHasNoErrors()->assertSet('countedCash', '')->assertSet('observation', '');
        $this->assertSame(1, $this->database->table('cash_reconciliations')->count());
    }

    public function test_movement_confirmation_is_exact_and_responsible_uses_the_user_name(): void
    {
        $name = User::findOrFail($this->actor)->name;
        Livewire::test(CashMovementsPanel::class)->call('openMovement')->set('amount', '2.50')->set('concept', 'Named responsible')
            ->call('recordMovement')->assertHasNoErrors()->assertSet('status', 'Movimiento confirmado')->assertSee($name)
            ->call('resolveMovement')->assertSet('status', 'Movimiento confirmado');
    }
}
