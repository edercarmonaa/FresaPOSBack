@php($fieldId = $prefix.'-'.$name)
<div class="account-field">
    <label for="{{ $fieldId }}">{{ $label }}</label>
    <div @class(['account-secret' => $type === 'password' && ($toggle ?? true)])>
        <input class="ui-auth-input" name="{{ $name }}" id="{{ $fieldId }}" type="{{ $type }}"
            autocomplete="{{ $autocomplete }}" aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}" required
            @if($errors->has($name)) aria-describedby="{{ $fieldId }}-error" @endif
            @if($type === 'password') data-account-secret @endif
            @if($autofocus ?? false) autofocus @endif
            @isset($inputmode) inputmode="{{ $inputmode }}" @endisset
            @isset($pattern) pattern="{{ $pattern }}" @endisset>
        @if($type === 'password' && ($toggle ?? true))
            <button type="button" class="account-visibility" data-account-visibility aria-controls="{{ $fieldId }}"
                aria-label="Mostrar u ocultar {{ mb_strtolower($label) }}" aria-pressed="false"><x-ui.icon name="eye" /></button>
        @endif
    </div>
    @error($name)<p class="ui-auth-error account-field-error" id="{{ $fieldId }}-error">{{ $message }}</p>@enderror
</div>
