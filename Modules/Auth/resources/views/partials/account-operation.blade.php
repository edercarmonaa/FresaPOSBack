<article class="ui-auth-card account-operation">
    <span class="account-operation-icon"><x-ui.icon :name="$icon" /></span>
    <h2>{{ $title }}</h2>
    <p class="account-muted">{{ $description }}</p>
    <x-ui.button :variant="($danger ?? false) ? 'danger' : 'secondary'"
        :id="'account-open-'.$operation" data-ui-dialog-open="account-dialog-{{ $operation }}"
        aria-haspopup="dialog" aria-controls="account-dialog-{{ $operation }}">{{ $action }}</x-ui.button>
</article>
