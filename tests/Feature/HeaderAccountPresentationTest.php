<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Modules\Users\Infrastructure\Persistence\Models\User;
use Tests\TestCase;

class HeaderAccountPresentationTest extends TestCase
{
    public function test_authenticated_header_escapes_name_and_uses_existing_csrf_protected_logout(): void
    {
        $user = new User;
        $user->forceFill(['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => '<script>alert(1)</script>', 'username' => 'header_fixture']);
        $this->actingAs($user, 'web');

        $html = view('layouts.partials.header', ['uiHasNavigation' => false, 'uiContext' => 'admin'])->render();
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
        $this->assertStringNotContainsString('<script>', $html);

        $dom = new DOMDocument;
        @$dom->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        $xpath = new DOMXPath($dom);
        $forms = $xpath->query('//form[@class="ui-header-logout"]');
        $this->assertCount(1, $forms);
        $this->assertSame('POST', $forms->item(0)->getAttribute('method'));
        $this->assertSame(route('auth.web.logout'), $forms->item(0)->getAttribute('action'));
        $this->assertCount(1, $xpath->query('.//input[@type="hidden" and @name="_token"]', $forms->item(0)));
        $this->assertCount(1, $xpath->query('.//button[@type="submit" and @aria-label="Cerrar sesión"]/*[local-name()="svg"]', $forms->item(0)));
    }

    public function test_guest_header_does_not_offer_logout_or_show_an_account_name(): void
    {
        $html = view('layouts.partials.header', ['uiHasNavigation' => false, 'uiContext' => 'auth'])->render();

        $this->assertStringNotContainsString('ui-header-user', $html);
        $this->assertStringNotContainsString('ui-header-logout', $html);
        $this->assertStringContainsString('data-ui-theme-select', $html);
    }
}
