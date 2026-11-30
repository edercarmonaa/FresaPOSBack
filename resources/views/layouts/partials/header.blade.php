<header class="ui-app-header" id="ui-app-header">
    <div class="ui-header-start">
        @if ($uiHasNavigation)
            <button type="button" class="ui-shell-button" data-ui-menu-toggle aria-controls="ui-navigation" aria-expanded="false" aria-label="Abrir menú principal"><x-ui.icon name="menu" /></button>
        @endif
        <a class="ui-brand" href="{{ url('/') }}">FresaPOS</a>
        <span class="ui-workspace-label">{{ ['pos' => 'Punto de venta', 'auth' => 'Acceso', 'admin' => 'Espacio de trabajo'][$uiContext] }}</span>
    </div>
    <div class="ui-header-actions">
        @auth('web')
            <span class="ui-header-user" title="{{ auth('web')->user()->name }}">{{ auth('web')->user()->name }}</span>
            <form class="ui-header-logout" method="POST" action="{{ route('auth.web.logout') }}">
                @csrf
                <button type="submit" class="ui-shell-button" aria-label="Cerrar sesión" title="Cerrar sesión"><x-ui.icon name="logout" /></button>
            </form>
        @endauth
        <label class="ui-header-theme"><span class="ui-sr-only">Apariencia</span><select class="ui-select" data-ui-theme-select><option value="auto">Automático</option><option value="light">Claro</option><option value="dark">Oscuro</option></select></label>
        <button type="button" class="ui-shell-button" data-ui-open-preferences aria-controls="ui-preferences" aria-haspopup="dialog" aria-label="Preferencias visuales"><x-ui.icon name="sun" /></button>
    </div>
</header>
