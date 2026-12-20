@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="mx-auto w-full max-w-5xl">
        <div class="grid overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm lg:grid-cols-[1.1fr_0.9fr]">
            <div class="p-6 sm:p-10">
                <div class="mb-7">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-600">Create your account</p>
                    <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">Register</h1>
                    <p class="mt-2 text-sm text-slate-500">Join the workspace to manage courses and student records.</p>
                </div>

                @include('partials.errors')

                <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                    @csrf

                    <x-form-input
                        label="Name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        placeholder="Your full name"
                        required
                        autofocus
                        autocomplete="name"
                    />

                    <x-form-input
                        label="Email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        required
                        autocomplete="email"
                    />

                    <x-form-input
                        label="Password"
                        name="password"
                        type="password"
                        placeholder="At least 8 characters"
                        required
                        autocomplete="new-password"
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

                    <x-form-input
                        label="Confirm password"
                        name="password_confirmation"
                        type="password"
                        placeholder="Re-enter your password"
                        required
                        autocomplete="new-password"
                    >
                        <x-slot:trailing>
                            <button type="button" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40"
                                    data-password-target="password_confirmation"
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
                            Register
                        </button>
                        <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40 sm:flex-1">
                            Already have an account?
                        </a>
                    </div>
                </form>
            </div>

            <aside class="hidden flex-col justify-between bg-brand-950 p-10 text-white lg:flex">
                <div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-xs font-bold tracking-[0.16em] ring-1 ring-inset ring-white/10">
                        TI
                    </span>

                    <h2 class="mt-10 text-2xl font-semibold leading-tight tracking-tight">A better way to run your training institute.</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-300">
                        Bring your course catalogue and learner records together in a clean, dependable workspace built for everyday administration.
                    </p>
                </div>

                <div class="mt-10 grid grid-cols-2 gap-3 border-t border-white/10 pt-8">
                    <div class="rounded-xl bg-white/5 p-4 ring-1 ring-inset ring-white/10">
                        <p class="text-xl font-semibold">Courses</p>
                        <p class="mt-1 text-xs text-slate-400">Plan and maintain offerings.</p>
                    </div>
                    <div class="rounded-xl bg-white/5 p-4 ring-1 ring-inset ring-white/10">
                        <p class="text-xl font-semibold">Students</p>
                        <p class="mt-1 text-xs text-slate-400">Keep records organized.</p>
                    </div>
                </div>
            </aside>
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
