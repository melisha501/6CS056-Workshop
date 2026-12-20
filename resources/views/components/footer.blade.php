<footer {{ $attributes->merge(['class' => 'mt-auto border-t border-slate-200/80 bg-white']) }}>
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-4 px-4 py-6 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-950 text-[10px] font-bold tracking-[0.14em] text-white">
                TI
            </span>
            <div class="leading-tight">
                <p class="font-semibold text-slate-700">Training Institute Management System</p>
                <p class="mt-0.5 text-xs text-slate-400">A focused workspace for courses and student records.</p>
            </div>
        </div>

        <p class="text-xs sm:text-right">&copy; {{ date('Y') }} Training Institute. All rights reserved.</p>
    </div>
</footer>
