@props(['name'])
@php
    $paths = [
        'search'   => 'M21 21l-4.3-4.3M11 18a7 7 0 100-14 7 7 0 000 14z',
        'arrow'    => 'M5 12h14M13 6l6 6-6 6',
        'back'     => 'M19 12H5M11 18l-6-6 6-6',
        'plus'     => 'M12 5v14M5 12h14',
        'menu'     => 'M4 7h16M4 12h16M4 17h16',
        'calendar' => 'M8 3v4M16 3v4M4 10h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'box'      => 'M21 8l-9-5-9 5 9 5 9-5zM3 8v8l9 5 9-5V8M12 13v8',
        'users'    => 'M16 19v-1a4 4 0 00-4-4H7a4 4 0 00-4 4v1M9.5 10a3.5 3.5 0 100-7 3.5 3.5 0 000 7zM21 19v-1a4 4 0 00-3-3.9M16 3.1a3.5 3.5 0 010 6.8',
        'clock'    => 'M12 7v5l3 2M12 21a9 9 0 100-18 9 9 0 000 18z',
        'check'    => 'M5 13l4 4L19 7',
        'alert'    => 'M12 8v5M12 16.5v.5M12 21a9 9 0 100-18 9 9 0 000 18z',
        'card'     => 'M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7zM3 10h18',
        'logout'   => 'M15 16l4-4-4-4M19 12H9M12 20H6a2 2 0 01-2-2V6a2 2 0 012-2h6',
    ];
@endphp
<svg {{ $attributes->merge(['class' => 'h-5 w-5 shrink-0']) }} viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="{{ $paths[$name] ?? '' }}"/>
</svg>
