<?php

namespace Tests\Integration;

use Illuminate\Support\Facades\Auth;
use Tests\Support\ReceiptsSqlServerTestCase;

class PosFinancePresentationHttpTest extends ReceiptsSqlServerTestCase
{
    public function test_real_pos_keeps_access_control_and_loads_financial_styles_once(): void
    {
        $this->get('/pos')->assertRedirect(route('login'));
        $response = $this->post('/login', ['username' => 'finance.fixture', 'password' => 'FinanceChanged!123'])->assertRedirect();
        $cookies = [];
        foreach ($response->headers->getCookies() as $cookie) {
            $cookies[$cookie->getName()] = $cookie->getValue();
        }
        Auth::forgetGuards();
        $response = $this->call('GET', '/pos', [], $cookies, [], ['HTTP_ACCEPT' => 'text/html']);
        $response->assertOk()->assertSee('ui-pos-module', false);
        foreach (['pos.css', 'pos-finance.css'] as $asset) {
            $this->assertSame(1, substr_count($response->getContent(), '/css/ui/'.$asset));
        }
    }
}
