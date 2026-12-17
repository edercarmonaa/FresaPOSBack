@auth('web')
    @php
        $navigationUser = auth('web')->user();
        $canSeeSalesAccount = $navigationUser->can('sales.view') && $navigationUser->can('catalog.products.view');
        $canSeeCatalogAccount = ! request()->routeIs('sales.pos') && (
            $navigationUser->can('catalog.categories.manage') || (
                $navigationUser->can('catalog.products.view') &&
                $navigationUser->canAny(['catalog.products.create', 'catalog.products.update', 'catalog.products.deactivate', 'catalog.products.restore'])
            )
        );
    @endphp
    @if ($canSeeSalesAccount || $canSeeCatalogAccount)
        <nav aria-label="Cuenta personal">
            <a href="{{ route('auth.account') }}" aria-label="Mi cuenta" title="Mi cuenta" class="ui-nav-link" @if(request()->routeIs('auth.account')) aria-current="page" @endif><x-ui.icon name="account" /><span class="ui-nav-label">Mi cuenta</span></a>
        </nav>
    @endif
    @foreach ([
        ['admin.users','Usuarios','users',$navigationUser->can('users.view')],
        ['admin.roles','Roles y permisos','settings',$navigationUser->can('roles.view')],
        [$navigationUser->can('users.view') ? 'auth.admin' : 'audit.activity','Seguridad','shield',$navigationUser->canAny(['users.view','audit.view'])],
        ['admin.tables','Mesas','tables',$navigationUser->can('settings.update') && $navigationUser->can('sales.view')],
    ] as [$destination,$label,$icon,$allowed])
        @if($allowed)
            <a href="{{ route($destination) }}" class="ui-nav-link" aria-label="{{ $label }}" @if(request()->routeIs($destination)) aria-current="page" @endif><x-ui.icon :name="$icon" /><span class="ui-nav-label">{{ $label }}</span></a>
        @endif
    @endforeach
@endauth
@unless(request()->routeIs('sales.pos'))
    @include('sales::reasons-navigation')
@endunless
