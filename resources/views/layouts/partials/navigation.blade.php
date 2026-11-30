<x-ui.nav-group label="Ventas" id="ui-nav-sales">@include('sales::navigation')</x-ui.nav-group>
<x-ui.nav-group label="Caja" id="ui-nav-cash">@include('cash::navigation')</x-ui.nav-group>
@unless(request()->routeIs('sales.pos'))
    <x-ui.nav-group label="Catálogo" id="ui-nav-catalog">@include('catalog::navigation')</x-ui.nav-group>
@endunless
<x-ui.nav-group label="Administración" id="ui-nav-administration">@include('layouts.partials.administration-navigation')</x-ui.nav-group>
@unless(request()->routeIs('sales.pos'))
    <x-ui.nav-group label="Reportes" id="ui-nav-reports">@include('reports::navigation')</x-ui.nav-group>
@endunless
