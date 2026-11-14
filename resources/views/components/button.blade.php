@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
    'icon' => null
])

@php
    $baseClasses = "inline-flex items-center justify-center gap-2 px-space-lg py-3 rounded-lg font-label-lg text-label-lg transition-all duration-200 cursor-pointer";
    
    $variants = [
        'primary' => 'bg-primary-container text-on-primary-container shadow-xl shadow-primary-container/25 hover:bg-primary hover:text-on-primary',
        'secondary' => 'bg-surface-container-high text-on-surface hover:text-secondary hover:bg-surface-bright border border-surface-container-high',
        'outline' => 'bg-transparent text-secondary border border-secondary/40 hover:bg-secondary/10 hover:border-secondary',
        'ghost' => 'bg-transparent text-on-surface-variant hover:text-on-surface hover:bg-surface-container'
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
        @if($icon)
            <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
        @if($icon)
            <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
        @endif
    </button>
@endif

