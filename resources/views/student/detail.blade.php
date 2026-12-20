@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="mx-auto w-full max-w-5xl space-y-5">
        <section class="overflow-hidden rounded-3xl border border-sky-100 bg-white shadow-sm">
            <div class="bg-brand-950 px-6 py-8 text-white sm:px-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sky-200">Student record #{{ $student->id }}</p>
                        <h1 class="mt-3 text-2xl font-semibold leading-tight tracking-tight sm:text-3xl [overflow-wrap:anywhere]">{{ $student->name }}</h1>
                        <p class="mt-3 text-sm text-slate-300 [overflow-wrap:anywhere]">{{ $student->email }}</p>
                        <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-400">
                            A complete view of this learner's contact details and personal information.
                        </p>
                    </div>

                    <a href="{{ route('students.edit', $student) }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-brand-950 shadow-sm transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/60 focus-visible:ring-offset-2 focus-visible:ring-offset-brand-950">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 20h9" />
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                        </svg>
                        Edit Student
                    </a>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <div class="mb-5 flex items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-slate-900">Student overview</h2>
                    <p class="text-xs text-slate-400">Last updated {{ $student->updated_at?->format('d M Y, H:i') }}</p>
                </div>

                <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Student ID</dt>
                        <dd class="mt-2 text-lg font-semibold text-slate-900">#{{ $student->id }}</dd>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Phone Number</dt>
                        <dd class="mt-2 text-lg font-semibold text-slate-900">{{ $student->phone }}</dd>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Date of Birth</dt>
                        <dd class="mt-2 text-lg font-semibold text-slate-900">
                            {{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}
                        </dd>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Age</dt>
                        <dd class="mt-2 text-lg font-semibold text-slate-900">
                            {{ $student->age !== null ? $student->age.' years old' : 'Not available' }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email Address</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900 [overflow-wrap:anywhere]">
                            <a href="mailto:{{ $student->email }}" class="text-brand-700 underline decoration-brand-300 underline-offset-4 transition hover:text-brand-900">{{ $student->email }}</a>
                        </dd>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Address</dt>
                        <dd class="mt-2 text-sm leading-relaxed text-slate-700 [overflow-wrap:anywhere]">
                            @if ($student->address)
                                {!! nl2br(e($student->address)) !!}
                            @else
                                Not provided
                            @endif
                        </dd>
                    </div>
                </div>

                <div class="mt-5 flex items-center gap-4 rounded-2xl border border-brand-100 bg-brand-50/60 p-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-brand-700 shadow-sm">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-900">Courses</p>
                        <p class="mt-0.5 text-sm text-slate-500">Open the course workspace to review training programmes.</p>
                    </div>
                    <a href="{{ route('courses.index') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-white px-3 py-2 text-xs font-semibold text-brand-700 shadow-sm transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40">
                        View
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </a>
                </div>

                <div class="mt-6 flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:flex-wrap">
                    <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        Back to Students
                    </a>

                    <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40 focus-visible:ring-offset-2">
                        Edit Student
                    </a>

                    <form action="{{ route('students.destroy', $student) }}" method="POST"
                          onsubmit="return confirm('Delete this student? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-5 py-3 text-sm font-semibold text-rose-700 transition hover:bg-rose-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40 sm:w-auto">
                            Delete Student
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
