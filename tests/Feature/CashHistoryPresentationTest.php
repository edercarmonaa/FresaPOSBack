<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Auth\Access\Gate as AccessGate;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Modules\Cash\Contracts\CashClosings;
use Modules\Cash\Http\CashDateTime;
use Modules\Cash\Http\Livewire\CashClosingPanel;
use Modules\Core\Contracts\DecimalDisplay;
use Modules\Users\Contracts\IdentityAccess;
use Modules\Users\Contracts\UserSnapshot;
use Modules\Users\Infrastructure\Persistence\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\UI07C\FixtureData;
use Tests\TestCase;

class CashHistoryPresentationTest extends TestCase
{
    public static function closingStates(): array
    {
        return array_filter(CashPresentationTest::states(), fn (array $case) => $case[0] === 'closing-panel');
    }

    #[DataProvider('closingStates')]
    public function test_history_values_are_preserved_in_table_and_receipt_is_inside_closed_dialog(string $view, string $state): void
    {
        $data = FixtureData::closing($state);
        $dom = new DOMDocument;
        @$dom->loadHTML('<?xml encoding="UTF-8">'.Blade::render(FixtureData::source($view), $data), LIBXML_NONET);
        $xpath = new DOMXPath($dom);
        $this->assertCount(7, $xpath->query('//table/thead/tr/th[@scope="col"]'));
        $this->assertSame('Cierre', $xpath->query('//table/thead/tr/th')->item(1)->textContent);
        $rows = $xpath->query('//table/tbody/tr');
        $this->assertCount(max(1, count($data['history']['items'])), $rows);
        foreach ($data['history']['items'] as $index => $item) {
            $cells = $xpath->query('./td', $rows->item($index));
            $this->assertCount(7, $cells);
            foreach (['register_name', 'closed_at', 'cash_session_id', 'expected_cash', 'counted_cash', 'difference'] as $column => $field) {
                $expected = $field === 'closed_at' ? CashDateTime::format($item[$field]) : ($column >= 3 ? '$ '.DecimalDisplay::format($item[$field]) : $item[$field]);
                $this->assertSame($expected, trim($cells->item($column)->textContent));
            }
            $this->assertSame($item['closed_at'], $xpath->query('./time', $cells->item(1))->item(0)->getAttribute('datetime'));
            $buttons = $xpath->query('./button[@type="button" and @aria-label="Ver resumen del cierre" and @aria-haspopup="dialog"]', $cells->item(6));
            $this->assertCount(1, $buttons);
            $this->assertSame("showClosing('".$item['cash_session_id']."')", $buttons->item(0)->getAttribute('wire:click'));
            $this->assertCount(1, $xpath->query('./*[local-name()="svg"]', $buttons->item(0)));
        }
        if ($data['history']['items'] === []) {
            $this->assertCount(1, $xpath->query('//table/tbody/tr/td[@colspan="7"]'));
            $this->assertStringContainsString('No hay cierres para estos filtros.', $rows->item(0)->textContent);
        }
        $expectedDialogs = (int) ($data['receipt'] !== []);
        $this->assertCount($expectedDialogs, $xpath->query('//dialog[@data-cash-summary-dialog and not(@open)]'));
        $this->assertCount($expectedDialogs, $xpath->query('//dialog[@aria-labelledby="cash-summary-dialog-title"]//*[@data-closing-receipt]'));
        $this->assertCount($expectedDialogs * 2, $xpath->query('//dialog//button[@data-cash-summary-close and @type="button"]'));
        $this->assertCount(0, $xpath->query('//*[@data-closing-receipt and not(ancestor::dialog)]'));
    }

    public function test_cash_navigation_is_a_direct_link_with_existing_permission(): void
    {
        $user = new User;
        $user->forceFill(['id' => FixtureData::SESSION, 'name' => 'Cash fixture', 'username' => 'cash_fixture']);
        $this->actingAs($user, 'web');
        foreach ([false, true] as $allowed) {
            Gate::swap(new AccessGate($this->app, fn () => $user));
            Gate::before(fn ($user, string $ability) => $allowed && $ability === 'cash.view');
            $dom = new DOMDocument;
            @$dom->loadHTML('<?xml encoding="UTF-8">'.view('layouts.partials.navigation')->render(), LIBXML_NONET);
            $xpath = new DOMXPath($dom);
            $this->assertCount((int) $allowed, $xpath->query('//a[@href="'.route('cash.desk').'" and not(ancestor::details)]'));
            $this->assertCount(0, $xpath->query('//details//a[@href="'.route('cash.desk').'"]'));
        }
    }

    private function historicalActor(): string
    {
        config(['database.default' => 'no_database', 'database.connections' => []]);
        $user = new User;
        $user->forceFill(['id' => FixtureData::SESSION, 'name' => 'Cash fixture', 'username' => 'cash_fixture']);
        $this->actingAs($user, 'web');
        $identity = $this->createStub(IdentityAccess::class);
        $identity->method('inspect')->willReturn(new UserSnapshot(FixtureData::SESSION, 'Cash fixture', 'cash_fixture', true, false, [], ['cash.view', 'cash.closings.view']));
        $this->app->instance(IdentityAccess::class, $identity);

        return FixtureData::SESSION;
    }

    public function test_livewire_emits_ready_only_after_success_and_repeated_summary_requests(): void
    {
        $actor = $this->historicalActor();
        $receipt = FixtureData::closing('balanced')['receipt'];
        $closings = $this->createMock(CashClosings::class);
        $closings->method('history')->willReturn(['items' => [], 'total' => 0, 'page' => 1]);
        $closings->expects($this->exactly(2))->method('reconciliation')->with($actor, $receipt['cash_session_id'])->willReturn($receipt);
        $this->app->instance(CashClosings::class, $closings);

        $panel = Livewire::test(CashClosingPanel::class);
        foreach ([1, 2] as $request) {
            $panel->call('showClosing', $receipt['cash_session_id'])
                ->assertSet('receipt.id', $receipt['id'])
                ->assertDispatched('cash-closing-summary-ready');
        }
    }

    public function test_failed_summary_query_does_not_emit_ready(): void
    {
        $actor = $this->historicalActor();
        $closings = $this->createMock(CashClosings::class);
        $closings->method('history')->willReturn(['items' => [], 'total' => 0, 'page' => 1]);
        $closings->expects($this->once())->method('reconciliation')->with($actor, FixtureData::SESSION)->willThrowException(ValidationException::withMessages(['closing' => 'Resumen no disponible.']));
        $this->app->instance(CashClosings::class, $closings);

        Livewire::test(CashClosingPanel::class)->call('showClosing', FixtureData::SESSION)
            ->assertHasErrors('closing')->assertSet('receipt', [])
            ->assertNotDispatched('cash-closing-summary-ready');
    }
}
