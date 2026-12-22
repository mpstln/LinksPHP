@props(['name'])

@php
    $paths = [
        'arrow-left' => '<path d="M19 12H5M12 19l-7-7 7-7" />',
        'close' => '<path d="M18 6L6 18M6 6l12 12" />',
        'check' => '<path d="M20 6L9 17l-5-5" />',
        'copy' =>
            '<rect x="9" y="9" width="13" height="13" rx="2" ry="2" /><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />',
    ];
@endphp

<svg {{ $attributes->merge(['class' => 'w-4 h-4']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor"
    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    {!! $paths[$name] ?? '' !!}
</svg>
