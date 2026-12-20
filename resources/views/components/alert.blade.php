@props(['type' => 'success'])

@php
    $tone = $type === 'danger'
        ? 'border-red-200 bg-red-50 text-red-700'
        : 'border-green-200 bg-green-50 text-green-700';
@endphp

<div {{ $attributes->merge(['class' => "rounded-lg border px-4 py-3 text-sm shadow-sm {$tone}", 'role' => 'status']) }}>
    {{ $slot }}
</div>
