@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    @php
        $difficultyClasses = [
            'easy' => 'bg-emerald-50 text-emerald-700',
            'medium' => 'bg-amber-50 text-amber-700',
            'hard' => 'bg-red-50 text-red-700',
        ];
    @endphp

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $course->name }}</h1>
            <p class="mt-1 text-sm text-slate-500">Course record #{{ $course->id }}</p>
        </div>

        <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
            Edit Course
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Course ID</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">#{{ $course->id }}</dd>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Course Name</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $course->name }}</dd>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Duration</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $course->duration }}</dd>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Course Fee</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ number_format((float) $course->fee, 2) }}</dd>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Difficulty</dt>
                <dd class="mt-1">
                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $difficultyClasses[strtolower($course->difficulty)] ?? 'bg-slate-100 text-slate-600' }}">
                        {{ $course->difficulty }}
                    </span>
                </dd>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</dt>
                <dd class="mt-1">
                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </dd>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Last Updated</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $course->updated_at?->format('d M Y, H:i') }}</dd>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 md:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900 [overflow-wrap:anywhere]">
                    @if ($course->description)
                        {!! nl2br(e($course->description)) !!}
                    @else
                        Not provided
                    @endif
                </dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:flex-wrap">
            <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400/40">
                Back to Courses
            </a>
            <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
                Edit Course
            </a>

            <form action="{{ route('courses.destroy', $course) }}" method="POST"
                  onsubmit="return confirm('Delete this course? This action cannot be undone.');">
                @csrf
                @method('DELETE')

                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500/40">
                    Delete Course
                </button>
            </form>
        </div>
    </div>
@endsection
