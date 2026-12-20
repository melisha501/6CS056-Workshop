@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="mx-auto w-full max-w-5xl space-y-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-600">Student workspace</p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">Edit Student</h1>
                <p class="mt-2 text-sm text-slate-500">Update the information for <span class="font-medium text-slate-700">{{ $student->name }}</span>.</p>
            </div>

            <a href="{{ route('students.show', $student) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Back to Details
            </a>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/60 px-6 py-5">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Edit student information</h2>
                    <p class="mt-0.5 text-sm text-slate-500">Changes are saved to this student record only.</p>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                @include('partials.errors')

                <form action="{{ route('students.update', $student) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <x-form-input
                            label="Full Name"
                            name="name"
                            type="text"
                            value="{{ old('name', $student->name) }}"
                            required
                            autofocus
                        />

                        <x-form-input
                            label="Email Address"
                            name="email"
                            type="email"
                            value="{{ old('email', $student->email) }}"
                            required
                        />

                        <x-form-input
                            label="Phone Number"
                            name="phone"
                            type="text"
                            value="{{ old('phone', $student->phone) }}"
                            required
                        />

                        <x-form-input
                            label="Date of Birth"
                            name="date_of_birth"
                            type="date"
                            value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
                            max="{{ date('Y-m-d') }}"
                        />

                        <div class="md:col-span-2">
                            <x-form-textarea label="Address" name="address" rows="3">{{ old('address', $student->address) }}</x-form-textarea>
                        </div>
                    </div>

                    <div class="mt-7 flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-55">
                            Update Student
                        </button>
                        <a href="{{ route('students.show', $student) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
