@props([
    'name',
    'class' => 'icon'
])

@php
    $path = public_path("icons/{$name}.svg");
@endphp

<span class="{{ $class }}">
    {!! file_exists($path) ? file_get_contents($path) : '' !!}
</span>
