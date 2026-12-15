<x-ui.dialog id="account-dialog-password" title="Cambiar contraseña" description="Confirma tu contraseña actual y elige una nueva." class="account-credential-dialog">
    @include('auth::partials.password-form', ['prefix'=>'account-password', 'modal'=>true])
</x-ui.dialog>
@php($operations = [
    'pin' => ['Configurar PIN', 'Usa de 4 a 6 dígitos. Puedes comenzar con cero.', 'auth.pin', 'Guardar PIN', false],
    'disable-pin' => ['Deshabilitar PIN', 'Tu PIN dejará de servir para cambiar de empleado. Puedes configurar uno nuevo más adelante.', 'auth.pin.disable', 'Deshabilitar PIN', true],
    'authorize-terminal' => ['Autorizar terminal', 'Confirma tu contraseña para habilitar el cambio de empleado en esta sesión.', 'auth.terminal', 'Autorizar terminal', false],
    'employee' => ['Cambiar empleado', 'Usa el nombre de usuario y el PIN del empleado entrante. La sesión de terminal debe estar autorizada.', 'auth.employee', 'Cambiar empleado', false],
])
@foreach($operations as $operation => [$title, $description, $endpoint, $submit, $danger])
    @continue($operation === 'authorize-terminal' && Gate::denies('cash.open'))
    <x-ui.dialog :id="'account-dialog-'.$operation" :title="$title" :description="$description" class="account-credential-dialog account-credential-dialog--compact">
        <form class="ui-auth-form account-credential-form" method="POST" action="{{ route($endpoint) }}" data-account-operation="{{ $operation }}">
            @csrf
            <div class="account-credential-fields">
                @if($operation === 'employee')
                    @include('auth::partials.account-field', ['prefix'=>'account-'.$operation, 'name'=>'username', 'label'=>'Usuario entrante', 'type'=>'text', 'autocomplete'=>'off', 'autofocus'=>true])
                    @include('auth::partials.account-field', ['prefix'=>'account-'.$operation, 'name'=>'pin', 'label'=>'PIN', 'type'=>'password', 'autocomplete'=>'off', 'inputmode'=>'numeric', 'toggle'=>false])
                @else
                    @include('auth::partials.account-field', ['prefix'=>'account-'.$operation, 'name'=>'current_password', 'label'=>'Contraseña actual', 'type'=>'password', 'autocomplete'=>'current-password', 'autofocus'=>true])
                    @if($operation === 'pin')
                        @include('auth::partials.account-field', ['prefix'=>'account-pin', 'name'=>'pin', 'label'=>'PIN nuevo', 'type'=>'password', 'autocomplete'=>'off', 'inputmode'=>'numeric', 'pattern'=>'[0-9]{4,6}', 'toggle'=>false])
                        @include('auth::partials.account-field', ['prefix'=>'account-pin', 'name'=>'pin_confirmation', 'label'=>'Confirma el PIN', 'type'=>'password', 'autocomplete'=>'off', 'inputmode'=>'numeric', 'pattern'=>'[0-9]{4,6}', 'toggle'=>false])
                    @endif
                @endif
            </div>
            <div class="account-credential-actions">
                <x-ui.button variant="secondary" data-ui-dialog-close>Cancelar</x-ui.button>
                <x-ui.button type="submit" :variant="$danger ? 'danger' : 'primary'">{{ $submit }}</x-ui.button>
            </div>
        </form>
    </x-ui.dialog>
@endforeach
