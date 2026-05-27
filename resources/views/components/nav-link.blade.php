@props(['active' => false])

@php
$classes = $active
    ? 'sidebar-item sidebar-item-active'
    : 'sidebar-item sidebar-item-inactive';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
