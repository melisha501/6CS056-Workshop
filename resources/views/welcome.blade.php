@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <div class="space-y-6">
        <section class="overflow-hidden rounded-3xl border border-brand-100 bg-white shadow-sm">
            <div class="grid lg:grid-cols-[1.5fr_1fr]">
                <div class="bg-brand-950 px-6 py-10 text-white sm:px-10 sm:py-14 lg:px-12">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-brand-200">Training operations, beautifully organized</p>

                    <h1 class="mt-5 max-w-2xl text-3xl font-semibold leading-tight tracking-tight sm:text-4xl lg:text-5xl">
                        Training Institute Management System
                    </h1>

                    <p class="mt-5 max-w-xl text-sm leading-relaxed text-slate-300 sm:text-base">
                        A calm, focused workspace for managing courses and student records. Keep every programme, enrolment detail and important update in one professional place.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-brand-950 shadow-sm transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/60 focus-visible:ring-offset-2 focus-visible:ring-offset-brand-950">
                            Login
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="m13 6 6 6-6 6" />
                            </svg>
                        </a>

                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:border-white/40 hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/60 focus-visible:ring-offset-2 focus-visible:ring-offset-brand-950">
                            Register
                        </a>
                    </div>
                </div>

                <div class="border-t border-slate-100 bg-slate-50/80 px-6 py-10 sm:px-10 lg:border-l lg:border-t-0">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Why teams use this workspace</h2>

                    <ul class="mt-6 space-y-5">
                        <li class="flex gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Course management</p>
                                <p class="mt-1 text-sm leading-relaxed text-slate-500">Plan programmes, track status and keep details consistent.</p>
                            </div>
                        </li>

                        <li class="flex gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-sky-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Student records</p>
                                <p class="mt-1 text-sm leading-relaxed text-slate-500">Search, review and maintain learner information with ease.</p>
                            </div>
                        </li>

                        <li class="flex gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-violet-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="18" height="11" x="3" y="11" rx="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Secure access</p>
                                <p class="mt-1 text-sm leading-relaxed text-slate-500">Role-aware access keeps administrative tools protected.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <section aria-label="System highlights" class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-brand-600">Clear structure</p>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">A consistent interface across every course and student screen.</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-sky-600">Fast workflows</p>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">Create, update and review records without unnecessary steps.</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-violet-600">Responsive by design</p>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">A comfortable experience on desktop, tablet and mobile.</p>
            </div>
        </section>
    </div>
@endsection
