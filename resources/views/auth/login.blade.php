@extends('layouts.app')

@section('title', 'Log In')

@section('content')
    <div class="mx-auto w-full max-w-5xl">
        <div class="grid overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm lg:grid-cols-[0.9fr_1.1fr]">
            <aside class="hidden flex-col justify-between bg-brand-950 p-10 text-white lg:flex">
                <div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-xs font-bold tracking-[0.16em] ring-1 ring-inset ring-white/10">
                        TI
                    </span>

                    <h2 class="mt-10 text-2xl font-semibold leading-tight tracking-tight">Welcome back to your training workspace.</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-300">
                        Sign in to manage your course catalogue, review student records and keep everything organized in one place.
                    </p>
                </div>

                <div class="mt-10 space-y-4 border-t border-white/10 pt-8">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/10 text-brand-100">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m5 12 4.5 4.5L19 7" />
                            </svg>
                        </span>
                        <p class="text-sm text-slate-300">A clear view of every course and learner record.</p>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/10 text-brand-100">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m5 12 4.5 4.5L19 7" />
                            </svg>
                        </span>
                        <p class="text-sm text-slate-300">Tools that stay consistent on every screen size.</p>
                    </div>
                </div>
            </aside>

            <div class="p-6 sm:p-10">
                <div class="mb-7">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-600">Account access</p>
                    <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">Log in</h1>
                    <p class="mt-2 text-sm text-slate-500">Enter your details to continue to the dashboard.</p>
                </div>

                @include('partials.errors')

                <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                    @csrf

                    <x-form-input
                        label="Email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        required
                        autofocus
                        autocomplete="email"
                    />

                    <x-form-input
                        label="Password"
                        name="password"
                        type="password"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >
                        <x-slot:trailing>
                            <button type="button" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40"
                                    data-password-target="password"
                                    aria-label="Show password"
                                    aria-pressed="false">
                                <svg data-icon-hidden class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg data-icon-visible class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 3l18 18" />
                                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                                    <path d="M9.9 5.2A10.6 10.6 0 0 1 12 5c6.4 0 10 7 10 7a17.7 17.7 0 0 1-2.2 3.2" />
                                    <path d="M6.2 6.2A17.7 17.7 0 0 0 2 12s3.6 7 10 7a10.8 10.8 0 0 0 4-.7" />
                                </svg>
                            </button>
                        </x-slot:trailing>
                    </x-form-input>

                    <div class="flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row">
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-55 sm:flex-1">
                            Log in
                        </button>
                        <a href="{{ route('register') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40 sm:flex-1">
                            Create an account
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-password-target]').forEach(function (button) {
        const input = document.getElementById(button.dataset.passwordTarget);

        if (!input) {
            return;
        }

        const hiddenIcon = button.querySelector('[data-icon-hidden]');
        const visibleIcon = button.querySelector('[data-icon-visible]');

        button.addEventListener('click', function () {
            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(isHidden));
            button.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');

            if (hiddenIcon) {
                hiddenIcon.classList.toggle('hidden', isHidden);
            }

            if (visibleIcon) {
                visibleIcon.classList.toggle('hidden', !isHidden);
            }
        });
    });
</script>
@endpush
