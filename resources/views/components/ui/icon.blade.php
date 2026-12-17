@props(['name' => 'info'])
@php
    $paths = [
        'info' => 'M12 11v6m0-10v.01M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0',
        'check' => 'm5 12 4 4L19 6',
        'warning' => 'm12 3 10 18H2L12 3m0 6v5m0 3v.01',
        'plus' => 'M12 5v14M5 12h14',
        'arrow-down' => 'M12 4v16m-6-6 6 6 6-6',
        'arrow-up' => 'M12 20V4m-6 6 6-6 6 6',
        'search' => 'M21 21l-5-5m2-6a8 8 0 1 1-16 0 8 8 0 0 1 16 0',
        'close' => 'm6 6 12 12M6 18 18 6',
        'sun' => 'M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5m-3 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0',
        'moon' => 'M21 12.8A9 9 0 0 1 11.2 3 9 9 0 1 0 21 12.8',
        'monitor' => 'M3 3h18v13H3V3m5 18h8m-4-5v5',
        'menu' => 'M4 6h16M4 12h16M4 18h16',
        'logout' => 'M9 4H4v16h5m5-12 4 4-4 4m-6-4h13',
        'eye' => 'M2 12s3-7 10-7 10 7 10 7-3 7-10 7S2 12 2 12m13 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0',
        'receipt' => 'M5 3l2 2 2-2 3 2 3-2 2 2 2-2v18l-2-2-2 2-3-2-3 2-2-2-2 2V3m4 5h6m-6 4h6m-6 4h3',
        'cash-register' => 'M4 13h16v8H4V13m1 0L6 3h11l2 10M8 6h7v4H8V6m0 11h2m4 0h2',
        'package' => 'm12 3 9 5v9l-9 5-9-5V8l9-5M3 8l9 5 9-5m-9 5v9M7.5 5.5l9 5',
        'categories' => 'M3 3h7v7H3V3m11 0h7v7h-7V3M3 14h7v7H3v-7m11 0h7v7h-7v-7',
        'shield' => 'M12 2 3 6v5q0 7 9 11 9-4 9-11V6z M8 11l3 3 5-5',
        'tables' => 'M3 6h18v5H3z M6 11v9m12-9v9M6 16h12',
        'users' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m20 0v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75M13 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0',
        'account' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0M16 9a4 4 0 1 1-8 0 4 4 0 0 1 8 0M5 19a7 7 0 0 1 14 0',
        'settings' => 'M3 7h8m4 0h6M3 17h12m4 0h2M11 4v6m4 4v6',
        'chart' => 'M4 3v17h17M8 16v-5m5 5V7m5 9V9',
        'summary' => 'M21 13A9 9 0 1 1 11 3v10h10M14 2v8h8a9 9 0 0 0-8-8',
        'clipboard-check' => 'M9 4H5v18h14V4h-4M9 2h6v4H9V2m-1 11 3 3 5-6',
    ];
@endphp
<svg {{ $attributes->class(['ui-icon']) }} viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="{{ $paths[$name] ?? $paths['info'] }}" /></svg>
