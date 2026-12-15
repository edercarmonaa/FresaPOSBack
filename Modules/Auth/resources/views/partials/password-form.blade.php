<form class="ui-auth-form account-credential-form" method="POST" action="{{ route('auth.password.update') }}"
    @if($modal) data-account-operation="password" @endif>
    @csrf
    <div class="account-credential-fields">
        <p class="account-password-requirements">Usa al menos 8 caracteres, con mayúscula, minúscula, número y símbolo. Se admiten hasta 72 bytes, sin caracteres de control.</p>
        @include('auth::partials.account-field', ['name'=>'current_password', 'label'=>'Contraseña actual', 'type'=>'password', 'autocomplete'=>'current-password', 'autofocus'=>$modal])
        @include('auth::partials.account-field', ['name'=>'password', 'label'=>'Contraseña nueva', 'type'=>'password', 'autocomplete'=>'new-password'])
        @include('auth::partials.account-field', ['name'=>'password_confirmation', 'label'=>'Confirma la nueva contraseña', 'type'=>'password', 'autocomplete'=>'new-password'])
    </div>
    <div class="account-credential-actions">
        @if($modal)<x-ui.button variant="secondary" data-ui-dialog-close>Cancelar</x-ui.button>@endif
        <x-ui.button type="submit">Guardar contraseña</x-ui.button>
    </div>
</form>
