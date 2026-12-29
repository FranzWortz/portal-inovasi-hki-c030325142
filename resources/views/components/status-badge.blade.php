@props(['status', 'size' => 'sm'])

@php
    $styles = \App\Models\Innovation::STATUS_STYLES[$status] ?? \App\Models\Innovation::STATUS_STYLES['Draft'];
    $padding = $size === 'md' ? 'px-3 py-1' : 'px-2.5 py-0.5';
@endphp

<span role="status" {{ $attributes->merge(['class' => "inline-flex items-center {$padding} rounded-full font-label text-label-sm shrink-0 {$styles}"]) }}>
    {{ $status }}
</span>
