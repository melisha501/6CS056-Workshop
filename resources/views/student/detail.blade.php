@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $student->name }}</h1>
            <p class="mt-1 text-sm text-slate-500">Student record #{{ $student->id }}</p>
        </div>

        <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
            Edit Student
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Student ID</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">#{{ $student->id }}</dd>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Full Name</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $student->name }}</dd>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email Address</dt>
                <dd class="mt-1 break-words text-base font-semibold">
                    <a href="mailto:{{ $student->email }}" class="text-blue-600 hover:text-blue-700 hover:underline">{{ $student->email }}</a>
                </dd>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Phone Number</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $student->phone }}</dd>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Date of Birth</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">
                    {{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}
                </dd>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Age</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">
                    {{ $student->age !== null ? $student->age.' years old' : 'Not available' }}
                </dd>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Last Updated</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $student->updated_at?->format('d M Y, H:i') }}</dd>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 md:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Address</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900 [overflow-wrap:anywhere]">
                    @if ($student->address)
                        {!! nl2br(e($student->address)) !!}
                    @else
                        Not provided
                    @endif
                </dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:flex-wrap">
            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400/40">
                Back to Students
            </a>
            <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
                Edit Student
            </a>

            <form action="{{ route('students.destroy', $student) }}" method="POST"
                  onsubmit="return confirm('Delete this student? This action cannot be undone.');">
                @csrf
                @method('DELETE')

                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500/40">
                    Delete Student
                </button>
            </form>
        </div>
    </div>
@endsection
