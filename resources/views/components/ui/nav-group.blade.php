@props(['label', 'id'])
@if (trim((string) $slot) !== '')
    <details class="ui-nav-group">
        <summary class="ui-nav-trigger" aria-controls="{{ $id }}"><span>{{ $label }}</span><span class="ui-nav-chevron" aria-hidden="true">⌄</span></summary>
        <div class="ui-nav-submenu" id="{{ $id }}">{{ $slot }}</div>
    </details>
@endif
