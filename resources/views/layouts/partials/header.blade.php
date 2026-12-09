<header class="ui-app-header {{ $uiHasNavigation ? 'ui-app-header--navigation' : '' }}" id="ui-app-header">
    <div class="ui-header-start">
        @if ($uiHasNavigation)
            <button type="button" class="ui-shell-button" data-ui-menu-toggle aria-controls="ui-navigation" aria-expanded="false" aria-label="Abrir menú principal"><x-ui.icon name="menu" /></button>
        @endif
        <a class="ui-brand" href="{{ url('/') }}">FresaPOS</a>
        <span class="ui-workspace-label">{{ ['pos' => 'Punto de venta', 'auth' => 'Acceso', 'admin' => 'Espacio de trabajo'][$uiContext] }}</span>
    </div>
    @if ($uiHasNavigation)
        <button type="button" class="ui-navigation-backdrop" data-ui-menu-close aria-label="Cerrar menú principal" tabindex="-1"></button>
        <div class="ui-navigation" id="ui-navigation" role="navigation" aria-label="Menú principal">
            <div class="ui-navigation-heading"><span>Menú principal</span><button type="button" class="ui-shell-button" data-ui-menu-close aria-label="Cerrar menú principal"><x-ui.icon name="close" /></button></div>
            {!! $uiNavigation !!}
        </div>
    @endif
    <div class="ui-header-actions">
        <details class="ui-shell-disclosure ui-appearance-menu" data-ui-appearance>
            <summary class="ui-shell-button" aria-controls="ui-appearance-options" aria-label="Apariencia" title="Apariencia"><x-ui.icon name="sun" class="ui-theme-light" /><x-ui.icon name="moon" class="ui-theme-dark" /><x-ui.icon name="monitor" class="ui-theme-auto" /></summary>
            <div class="ui-header-dropdown" id="ui-appearance-options">
                <label class="ui-header-theme"><span>Apariencia</span><select class="ui-select" data-ui-theme-select><option value="auto">Automático</option><option value="light">Claro</option><option value="dark">Oscuro</option></select></label>
                <button type="button" class="ui-preferences-link" data-ui-open-preferences aria-controls="ui-preferences" aria-haspopup="dialog"><x-ui.icon name="settings" /><span>Preferencias visuales</span></button>
            </div>
        </details>
        @auth('web')
            @unless(request()->routeIs('login'))
            <details class="ui-shell-disclosure ui-user-menu" data-ui-user-menu>
                <summary class="ui-user-trigger" aria-controls="ui-user-options" aria-label="Opciones de {{ auth('web')->user()->name }}" title="{{ auth('web')->user()->name }}">
                    <span class="ui-user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth('web')->user()->name, 0, 1)) }}</span>
                    <span class="ui-header-user">{{ auth('web')->user()->name }}</span><span class="ui-nav-chevron" aria-hidden="true">⌄</span>
                </summary>
                <div class="ui-header-dropdown" id="ui-user-options">
                    <p class="ui-user-menu-name">{{ auth('web')->user()->name }}</p>
                    <form class="ui-header-logout" method="POST" action="{{ route('auth.web.logout') }}">
                        @csrf
                        <button type="submit" class="ui-logout-action" aria-label="Cerrar sesión" title="Cerrar sesión"><x-ui.icon name="logout" /><span>Cerrar sesión</span></button>
                    </form>
                </div>
            </details>
            @endunless
        @endauth
    </div>
</header>
