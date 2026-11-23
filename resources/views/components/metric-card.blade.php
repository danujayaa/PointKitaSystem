@props(['title', 'value', 'color' => 'green'])

@php
    $colorClasses = [
        'green' => [
            'icon' => 'bg-brand-50 text-brand-800',
        ],
        'blue' => [
            'icon' => 'bg-blue-50 text-blue-600',
        ],
        'purple' => [
            'icon' => 'bg-purple-50 text-purple-600',
        ],
        'amber' => [
            'icon' => 'bg-amber-50 text-amber-700',
        ],
        'red' => [
            'icon' => 'bg-red-50 text-red-600',
        ],
    ];

    $selectedColor = $colorClasses[$color] ?? $colorClasses['green'];
@endphp

<article
    {{ $attributes->class([
        'flex min-w-0 items-start gap-4 rounded-2xl border border-surface-border',
        'bg-surface-card p-4 shadow-subtle sm:p-5',
    ]) }}>

    {{-- ICON --}}
    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $selectedColor['icon'] }}">
        @isset($icon)
            {{ $icon }}
        @else
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="4" />
            </svg>
        @endisset
    </div>

    {{-- CONTENT --}}
    <div class="min-w-0 flex-1">
        <p class="text-xs font-medium text-ink-muted">
            {{ $title }}
        </p>

        <p @if(isset($valueId)) id="{{ $valueId }}" @endif class="mt-1 break-words text-lg font-bold tracking-tight text-ink-main sm:text-xl">
            {{ $value }}
        </p>

        @isset($description)
            <div class="mt-2 text-xs text-ink-muted">
                {{ $description }}
            </div>
        @endisset
    </div>
</article>
