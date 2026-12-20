@props(['type' => 'success'])

@php
    $styles = [
        'success' => [
            'border-emerald-200 bg-emerald-50 text-emerald-950',
            'bg-emerald-100 text-emerald-700',
        ],
        'danger' => [
            'border-rose-200 bg-rose-50 text-rose-950',
            'bg-rose-100 text-rose-700',
        ],
        'error' => [
            'border-rose-200 bg-rose-50 text-rose-950',
            'bg-rose-100 text-rose-700',
        ],
        'warning' => [
            'border-amber-200 bg-amber-50 text-amber-950',
            'bg-amber-100 text-amber-700',
        ],
        'info' => [
            'border-sky-200 bg-sky-50 text-sky-950',
            'bg-sky-100 text-sky-700',
        ],
    ];

    [$tone, $iconTone] = $styles[$type] ?? $styles['info'];
@endphp

<div {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-2xl border px-4 py-3.5 text-sm shadow-sm {$tone}", 'role' => 'status']) }}>
    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $iconTone }}">
        @if (in_array($type, ['danger', 'error', 'warning'], true))
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                <path d="M12 8v5" />
                <path d="M12 17h.01" />
            </svg>
        @elseif ($type === 'success')
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m5 12 4.5 4.5L19 7" />
            </svg>
        @else
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                <path d="M12 11v6" />
                <path d="M12 7h.01" />
            </svg>
        @endif
    </span>

    <div class="min-w-0 flex-1 leading-relaxed">
        {{ $slot }}
    </div>
</div>
