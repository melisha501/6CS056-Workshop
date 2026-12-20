@props(['label', 'name', 'rows' => 4])

@php
    $hasError = $errors->has($name);

    $textareaClasses = 'w-full resize-y rounded-xl border bg-white px-3.5 py-2.5 text-sm leading-relaxed text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4';
    $textareaClasses .= $hasError
        ? ' border-rose-300 focus:border-rose-500 focus:ring-rose-500/10'
        : ' border-slate-200 hover:border-slate-300 focus:border-brand-500 focus:ring-brand-500/10';

    $ariaAttributes = $hasError
        ? ['aria-invalid' => 'true', 'aria-describedby' => $name.'-error']
        : [];
@endphp

<div class="flex flex-col gap-2">
    <label for="{{ $name }}" class="text-sm font-semibold text-slate-700">{{ $label }}</label>

    <textarea
        rows="{{ $rows }}"
        {{ $attributes->merge(array_merge([
            'id' => $name,
            'name' => $name,
            'class' => $textareaClasses,
        ], $ariaAttributes)) }}
    >{{ $slot }}</textarea>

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
