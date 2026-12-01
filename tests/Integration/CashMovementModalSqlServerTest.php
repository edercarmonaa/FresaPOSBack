<?php

namespace Tests\Integration;

use Livewire\Livewire;
use Modules\Cash\Http\Livewire\CashMovementsPanel;
use Modules\Core\Contracts\OperationIntent;
use Modules\Core\Infrastructure\Persistence\SqlOperationLock;
use Modules\Users\Infrastructure\Persistence\Models\User;
use Tests\Support\FinanceSqlServerTestCase;
use Tests\Support\TestDatabaseGuard;

class CashMovementModalSqlServerTest extends FinanceSqlServerTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::findOrFail($this->actor), 'web');
    }

    public function test_open_and_cancel_clear_all_fields_without_recording_money(): void
    {
        $panel = Livewire::test(CashMovementsPanel::class)->set('movementType', 'cash_out')->set('amount', '12.50')->set('concept', 'Old draft')
            ->call('openMovement')->assertDispatched('cash-movement-modal-open')->assertSet('movementType', 'cash_in')->assertSet('amount', '')->assertSet('concept', '');
        $key = $panel->get('movementKey');
        $panel->set('movementType', 'cash_out')->set('amount', '12.50')->set('concept', 'Cancelled draft')->call('cancelMovement')
            ->assertDispatched('cash-movement-modal-close')->assertSet('movementType', 'cash_in')->assertSet('amount', '')->assertSet('concept', '')->assertSet('movementKey', $key);
        $this->assertSame(0, $this->database->table('cash_movements')->count());
        $this->assertSame('100.0000', $this->funds()['expected_cash']);
    }

    public function test_confirm_clears_fields_and_next_open_creates_an_explicit_new_intention(): void
    {
        $panel = Livewire::test(CashMovementsPanel::class)->call('openMovement');
        $key = $panel->get('movementKey');
        $panel->set('movementType', 'cash_out')->set('amount', '2.50')->set('concept', 'Modal withdrawal')->call('recordMovement')
            ->assertHasNoErrors()->assertDispatched('cash-movement-modal-close')->assertSet('movementType', 'cash_in')->assertSet('amount', '')->assertSet('concept', '')
            ->assertSet('movementKey', $key)->assertSet('resolved', true);
        $this->assertSame(1, $this->database->table('cash_movements')->count());
        $this->assertSame('97.5000', $this->funds()['expected_cash']);
        $panel->call('openMovement')->assertDispatched('cash-movement-modal-open')->assertSet('resolved', false)->assertSet('amount', '')->assertSet('concept', '');
        $this->assertNotSame($key, $panel->get('movementKey'));
        $this->assertSame(1, $this->database->table('cash_movements')->count());
    }

    public function test_validation_keeps_capture_until_cancel_without_closing_modal(): void
    {
        $panel = Livewire::test(CashMovementsPanel::class)->call('openMovement')
            ->set('amount', '1.001')->set('concept', 'Retained draft')->call('recordMovement')->assertHasErrors('amount')
            ->assertSet('amount', '1.001')->assertSet('concept', 'Retained draft')->assertNotDispatched('cash-movement-modal-close');
        $panel->call('cancelMovement')->assertHasNoErrors()->assertSet('amount', '')->assertSet('concept', '')->assertDispatched('cash-movement-modal-close');
        $this->assertSame(0, $this->database->table('cash_movements')->count());
    }

    public function test_cancel_does_not_erase_or_replace_a_pending_financial_intention(): void
    {
        $panel = Livewire::test(CashMovementsPanel::class)->call('openMovement');
        $key = $panel->get('movementKey');
        config(['database.connections.modal_hold' => config('database.connections.sqlsrv_testing')]);
        $holding = app('db')->connection('modal_hold');
        TestDatabaseGuard::assertConnected($holding);
        $locks = app(SqlOperationLock::class);
        $resource = $locks->resource(OperationIntent::context($this->actor), $key);
        $this->assertTrue($locks->acquire($holding->getPdo(), $resource));
        try {
            $panel->set('amount', '2.50')->set('concept', 'Pending modal movement')->call('recordMovement')->assertSet('pending', true);
            $panel->call('cancelMovement')->assertSet('movementKey', $key)->assertSet('amount', '2.50')->assertSet('concept', 'Pending modal movement');
            $panel->call('openMovement')->assertSet('movementKey', $key)->assertNotDispatched('cash-movement-modal-open');
        } finally {
            $locks->release($holding->getPdo(), $resource);
            app('db')->purge('modal_hold');
        }
        $panel->call('resolveMovement')->assertSet('pending', false)->call('recordMovement')->assertHasNoErrors()->assertSet('amount', '')->assertSet('concept', '');
        $this->assertSame(1, $this->database->table('cash_movements')->count());
        $this->assertSame('102.5000', $this->funds()['expected_cash']);
    }
}
