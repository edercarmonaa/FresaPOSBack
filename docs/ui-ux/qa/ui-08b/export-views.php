<?php

use Illuminate\Auth\Access\Gate as AccessGate;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Modules\Sales\Contracts\SaleSnapshot;
use Modules\Sales\Contracts\SalesOperations;
use Modules\Users\Infrastructure\Persistence\Models\User;
use Tests\Fixtures\UI08B\FixtureData;

require getcwd().'/vendor/autoload.php';
$app = require getcwd().'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
config(['database.default' => 'ui08b_no_database', 'database.connections' => [], 'session.driver' => 'array']);
URL::forceRootUrl('http://127.0.0.1:8102');
$user = new User;
$user->forceFill(['id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV', 'name' => 'QA UI-08B', 'username' => 'ui_fixture']);
auth('web')->setUser($user);
Gate::swap(new AccessGate($app, fn () => $user));
Gate::before(fn () => true);
$app->instance(SalesOperations::class, new class
{
    public function sale(string $actor, string $saleId): SaleSnapshot
    {
        return FixtureData::sale(closed: true);
    }
});
$directory = getcwd().'/docs/ui-ux/qa/ui-08b/fixtures';
$count = 0;
foreach (['before', 'after'] as $phase) {
    foreach (FixtureData::CASES as $panel => $states) {
        foreach ($states as $state) {
            request()->setRouteResolver(fn () => (new Route('GET', '/', fn () => null))->name('sales.pos'));
            $source = file_get_contents(base_path(($phase === 'before' ? 'tests/Fixtures/UI08B/' : 'Modules/Sales/resources/views/livewire/').$panel.'.blade.php'));
            $body = Blade::render($source, FixtureData::make($panel, $state));
            $shell = file_get_contents(base_path($phase === 'before' ? 'tests/Fixtures/UI08B/pos.blade.php' : 'Modules/Sales/resources/views/pos.blade.php'));
            $body = '<h1>Panel financiero · QA UI-08B</h1><p role="note">Datos ficticios '.$phase.'. Sin SQL, sesión ni operaciones reales.</p><section class="pos ui-pos-module">'.view('sales::partials.styles')->render().'<div class="ui-finance-preview"><div class="ui-pos-financial ui-legacy-light">'.$body.'</div></div></section>';
            $html = Blade::render(str_replace('<livewire:sales.pos />', $body, $shell));
            $html = str_replace('</head>', '<style>.ui-finance-preview{max-width:370px;margin:24px auto}.ui-finance-preview .ui-pos-financial{border-radius:12px}[wire\\:loading],[wire\\:loading\\.delay],[wire\\:offline]{display:none!important}@media(min-width:1024px) and (max-width:1199px){.ui-finance-preview{max-width:330px}}</style></head>', $html);
            $html = preg_replace('/((?:name="csrf-token" content|data-csrf|name="_token" value)=")[^"]*/', '$1UI08B_STATIC_NO_SESSION', $html);
            file_put_contents($directory.'/'.$phase.'-'.$panel.'-'.$state.'.html', $html);
            $count++;
        }
    }
}
echo 'Exportadas '.$count." fixtures financieras sin conexión SQL.\n";
