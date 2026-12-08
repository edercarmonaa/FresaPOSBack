<x-ui.nav-group label="Ventas" id="ui-nav-sales" icon="receipt">@include('sales::navigation')</x-ui.nav-group>
@include('cash::navigation')
@unless(request()->routeIs('sales.pos'))
    <x-ui.nav-group label="Catálogo" id="ui-nav-catalog" icon="package">@include('catalog::navigation')</x-ui.nav-group>
@endunless
<x-ui.nav-group label="Administración" id="ui-nav-administration" icon="settings">@include('layouts.partials.administration-navigation')</x-ui.nav-group>
@unless(request()->routeIs('sales.pos'))
    <x-ui.nav-group label="Reportes" id="ui-nav-reports" icon="chart">@include('reports::navigation')</x-ui.nav-group>
@endunless
