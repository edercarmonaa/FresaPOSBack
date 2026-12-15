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
use Tests\TestCase;

final class AccountDialogPresentationTest extends TestCase
{
    public static function permissions(): array
    {
        return ['operational' => [false], 'authorized' => [true]];
    }

    #[DataProvider('permissions')]
    public function test_tabs_and_dialogs_keep_permissions_and_form_contracts(bool $allowed): void
    {
        Gate::swap(new AccessGate($this->app, fn () => new User));
        Gate::before(fn () => $allowed);
        $source = file_get_contents(base_path('Modules/Auth/resources/views/account.blade.php'));
        $html = Blade::render(str_replace('<livewire:auth.sessions />', '', $source), AccountFixture::make('errors'));
        $dom = $this->document($html);
        $ids = array_map(fn ($id) => $id->value, iterator_to_array($dom->query('//@id')));
        $this->assertSame($ids, array_unique($ids));
        $this->assertCount(4, $dom->query('//*[@role="tab"][@type="button"]'));
        $this->assertCount(1, $dom->query('//*[@role="tab"][@aria-selected="true"][@tabindex="0"]'));
        $this->assertCount(3, $dom->query('//*[@role="tabpanel"][@hidden]'));
        foreach ($dom->query('//*[@role="tab"]') as $tab) {
            $this->assertCount(1, $dom->query('//*[@id="'.$tab->getAttribute('aria-controls').'"][@aria-labelledby="'.$tab->getAttribute('id').'"]'));
        }

        $expected = [
            'password' => ['auth.password.update', ['current_password', 'password', 'password_confirmation']],
            'pin' => ['auth.pin', ['current_password', 'pin', 'pin_confirmation']],
            'disable-pin' => ['auth.pin.disable', ['current_password']],
            'employee' => ['auth.employee', ['username', 'pin']],
        ];
        if ($allowed) {
            $expected['authorize-terminal'] = ['auth.terminal', ['current_password']];
        }
        $this->assertCount(count($expected), $dom->query('//dialog[contains(@class,"account-credential-dialog")]'));
        $this->assertCount(0, $dom->query('//dialog[@open] | //form//form | //input[@data-account-secret]/@value'));
        foreach ($expected as $name => [$route, $fields]) {
            $form = '//dialog[@id="account-dialog-'.$name.'"]/descendant::form';
            $this->assertCount(1, $dom->query($form.'[@method="POST"][@action="'.route($route).'"]'));
            $this->assertCount(1, $dom->query($form.'//input[@name="_token"][@type="hidden"]'));
            $this->assertCount(1, $dom->query($form.'//button[@type="submit"]'));
            $this->assertCount(1, $dom->query('//button[@type="button"][@aria-controls="account-dialog-'.$name.'"]'));
            $this->assertSame($fields, array_map(fn ($input) => $input->getAttribute('name'), iterator_to_array($dom->query($form.'//input[@name!="_token"]'))));
        }
        $this->assertCount($allowed ? 1 : 0, $dom->query('//a[@class="account-admin-link"][@href="'.route('auth.admin').'"]'));
        $this->assertCount(2, $dom->query('//dialog[@id="account-dialog-pin"]//input[@pattern="[0-9]{4,6}"][@inputmode="numeric"]'));
    }

    public function test_password_screen_and_session_dates_preserve_underlying_values(): void
    {
        $values = AccountFixture::make();
        $dom = $this->document(view('auth::password', $values)->render());
        $this->assertCount(1, $dom->query('//form[@action="'.route('auth.password.update').'"]'));
        $this->assertCount(1, $dom->query('//input[@name="current_password"][@autocomplete="current-password"]'));
        $this->assertCount(2, $dom->query('//input[@autocomplete="new-password"]'));
        $raw = '2026-12-15T16:14:23.123456Z';
        $html = view('auth::partials.session-date', ['timestamp' => $raw])->render();
        $this->assertStringContainsString('15 dic. 2026', $html);
        $this->assertStringContainsString('16:14:23 UTC', $html);
        $this->assertStringContainsString('datetime="'.$raw.'"', $html);
        $this->assertStringContainsString('Valor original: '.$raw, $html);
    }

    private function document(string $html): DOMXPath
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);

        return new DOMXPath($document);
    }
}
