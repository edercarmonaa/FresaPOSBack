<?php

namespace Tests\Integration;

use Livewire\Livewire;
use Modules\Cash\Http\Livewire\CashClosingPanel;
use Modules\Core\Contracts\OperationIntent;
use Modules\Core\Infrastructure\Persistence\SqlOperationLock;
use Modules\Users\Infrastructure\Persistence\Models\User;
use Tests\Support\ReconciliationSqlServerTestCase;
use Tests\Support\TestDatabaseGuard;

class CashClosingReentrySqlServerTest extends ReconciliationSqlServerTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::findOrFail($this->actor), 'web');
    }

    public function test_completed_closing_is_recovered_without_reopening_summary_on_reentry(): void
    {
        $panel = Livewire::test(CashClosingPanel::class)->call('beginClosing')->set('countedCash', '100.00')->set('observation', 'Verified count')
            ->call('confirmClosing')->assertHasNoErrors()->assertDispatched('cash-session-closed');
        $key = $panel->get('key');
        $receipt = $panel->get('receipt');
        $persisted = $this->database->table('cash_reconciliations')->value('summary');
        $returned = Livewire::test(CashClosingPanel::class)->assertSet('key', $key)->assertSet('receipt.id', $receipt['id'])
            ->assertSet('formOpen', false)->assertSet('pending', false)->assertNotDispatched('cash-session-closed')->assertNotDispatched('cash-count-started');
        $returned->call('showClosing', $this->sessionId)->assertHasNoErrors()->assertDispatched('cash-closing-summary-ready');
        $returned->call('queryClosing')->assertHasNoErrors()->assertDispatched('cash-session-closed');
        $this->assertSame($persisted, $this->database->table('cash_reconciliations')->value('summary'));
        $this->assertSame(1, $this->database->table('cash_reconciliations')->count());
    }

    public function test_pending_closing_keeps_its_intention_and_recovery_on_reentry(): void
    {
        $panel = Livewire::test(CashClosingPanel::class)->call('beginClosing');
        $key = $panel->get('key');
        config(['database.connections.reentry_hold' => config('database.connections.sqlsrv_testing')]);
        $holding = app('db')->connection('reentry_hold');
        TestDatabaseGuard::assertConnected($holding);
        $locks = app(SqlOperationLock::class);
        $resource = $locks->resource(OperationIntent::context($this->actor), $key);
        $this->assertTrue($locks->acquire($holding->getPdo(), $resource));
        try {
            $panel->set('countedCash', '100.00')->set('observation', 'Pending count')->call('confirmClosing')->assertSet('pending', true);
            Livewire::test(CashClosingPanel::class)->assertSet('key', $key)->assertSet('cashSessionId', $this->sessionId)
                ->assertSet('submitted', true)->assertSet('pending', true)->assertSet('formOpen', true)
                ->assertDispatched('cash-count-started')->assertNotDispatched('cash-session-closed');
        } finally {
            $locks->release($holding->getPdo(), $resource);
            app('db')->purge('reentry_hold');
        }
        $this->assertSame(0, $this->database->table('cash_reconciliations')->count());
    }

    public function test_entering_without_an_intention_only_opens_history_when_requested(): void
    {
        $receipt = $this->closeCount();
        Livewire::test(CashClosingPanel::class)->assertSet('receipt', [])->assertSet('formOpen', false)
            ->assertNotDispatched('cash-session-closed')->assertNotDispatched('cash-count-started')
            ->call('showClosing', $this->sessionId)->assertHasNoErrors()->assertSet('receipt.id', $receipt['id'])->assertDispatched('cash-closing-summary-ready');
    }
}
