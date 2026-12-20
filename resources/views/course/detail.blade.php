@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    @php
        $difficultyClasses = [
            'easy' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10',
            'medium' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/10',
            'hard' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/10',
        ];
    @endphp

    <div class="mx-auto w-full max-w-5xl space-y-5">
        <section class="overflow-hidden rounded-3xl border border-brand-100 bg-white shadow-sm">
            <div class="bg-brand-950 px-6 py-8 text-white sm:px-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-200">Course record #{{ $course->id }}</p>
                        <h1 class="mt-3 text-2xl font-semibold leading-tight tracking-tight sm:text-3xl [overflow-wrap:anywhere]">{{ $course->name }}</h1>
                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-300">A complete view of this programme, its delivery details and current status.</p>

                        <div class="mt-5 flex flex-wrap items-center gap-2">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $difficultyClasses[strtolower($course->difficulty)] ?? 'bg-white/10 text-white' }}">
                                {{ $course->difficulty }}
                            </span>
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-emerald-400/15 text-emerald-100 ring-1 ring-inset ring-emerald-300/20' : 'bg-white/10 text-slate-300 ring-1 ring-inset ring-white/10' }}">
                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('courses.edit', $course) }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-brand-950 shadow-sm transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/60 focus-visible:ring-offset-2 focus-visible:ring-offset-brand-950">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 20h9" />
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                        </svg>
                        Edit Course
                    </a>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <div class="mb-5 flex items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-slate-900">Course overview</h2>
                    <p class="text-xs text-slate-400">Last updated {{ $course->updated_at?->format('d M Y, H:i') }}</p>
                </div>

                <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Course ID</dt>
                        <dd class="mt-2 text-lg font-semibold text-slate-900">#{{ $course->id }}</dd>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Duration</dt>
                        <dd class="mt-2 text-lg font-semibold text-slate-900">{{ $course->duration }}</dd>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Course Fee</dt>
                        <dd class="mt-2 text-lg font-semibold text-slate-900">{{ number_format((float) $course->fee, 2) }}</dd>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</dt>
                        <dd class="mt-2 text-lg font-semibold text-slate-900">{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
                    </div>
                </dl>

                <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</dt>
                    <dd class="mt-2 text-sm leading-relaxed text-slate-700 [overflow-wrap:anywhere]">
                        @if ($course->description)
                            {!! nl2br(e($course->description)) !!}
                        @else
                            Not provided
                        @endif
                    </dd>
                </div>

                <div class="mt-6 flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:flex-wrap">
                    <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        Back to Courses
                    </a>

                    <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40 focus-visible:ring-offset-2">
                        Edit Course
                    </a>

                    <form action="{{ route('courses.destroy', $course) }}" method="POST"
                          onsubmit="return confirm('Delete this course? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-5 py-3 text-sm font-semibold text-rose-700 transition hover:bg-rose-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40 sm:w-auto">
                            Delete Course
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
