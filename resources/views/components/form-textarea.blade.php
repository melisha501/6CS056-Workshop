@props(['label', 'name', 'rows' => 4])

<div class="flex flex-col gap-2">
    <label for="{{ $name }}" class="text-sm font-semibold text-slate-700">{{ $label }}</label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        {{ $attributes->merge(['class' => 'w-full resize-y rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/25' . ($errors->has($name) ? ' border-red-400 focus:border-red-500 focus:ring-red-500/25' : '')]) }}
    >{{ $slot }}</textarea>

    @error($name)
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
