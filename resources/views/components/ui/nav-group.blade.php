@props(['label', 'id', 'icon' => null])
@if (trim((string) $slot) !== '')
    <details class="ui-nav-group ui-shell-disclosure">
        <summary class="ui-nav-trigger" aria-controls="{{ $id }}">@if($icon)<x-ui.icon :name="$icon" />@endif<span>{{ $label }}</span><span class="ui-nav-chevron" aria-hidden="true">⌄</span></summary>
        <div class="ui-nav-submenu" id="{{ $id }}">{{ $slot }}</div>
    </details>
@endif
