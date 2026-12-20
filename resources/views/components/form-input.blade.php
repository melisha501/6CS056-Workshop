@props(['label', 'name', 'type' => 'text'])

@php
    $hasError = $errors->has($name);
    $hasTrailing = isset($trailing) && trim((string) $trailing) !== '';

    $inputClasses = 'peer w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4';
    $inputClasses .= $hasError
        ? ' border-rose-300 focus:border-rose-500 focus:ring-rose-500/10'
        : ' border-slate-200 hover:border-slate-300 focus:border-brand-500 focus:ring-brand-500/10';
    $inputClasses .= $hasTrailing ? ' pr-12' : '';

    $ariaAttributes = $hasError
        ? ['aria-invalid' => 'true', 'aria-describedby' => $name.'-error']
        : [];
@endphp

<div class="flex flex-col gap-2">
    <label for="{{ $name }}" class="text-sm font-semibold text-slate-700">{{ $label }}</label>

    <div class="relative">
        <input
            type="{{ $type }}"
            {{ $attributes->merge(array_merge([
                'id' => $name,
                'name' => $name,
                'class' => $inputClasses,
            ], $ariaAttributes)) }}
        >

        @if ($hasTrailing)
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                <div class="pointer-events-auto flex items-center">
                    {{ $trailing }}
                </div>
            </div>
        @endif
    </div>

    @error($name)
        <p id="{{ $name }}-error" class="flex items-start gap-1.5 text-xs font-medium text-rose-600">
            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                <path d="M12 8v5" />
                <path d="M12 17h.01" />
            </svg>
            <span>{{ $message }}</span>
        </p>
    @enderror
</div>
