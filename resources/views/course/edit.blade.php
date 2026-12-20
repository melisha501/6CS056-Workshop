@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mx-auto w-full max-w-5xl space-y-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-600">Course workspace</p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">Edit Course</h1>
                <p class="mt-2 text-sm text-slate-500">Update the information for <span class="font-medium text-slate-700">{{ $course->name }}</span>.</p>
            </div>

            <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Back to Details
            </a>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/60 px-6 py-5">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Edit course information</h2>
                    <p class="mt-0.5 text-sm text-slate-500">Changes are saved to this course record only.</p>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                @include('partials.errors')

                <form action="{{ route('courses.update', $course) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <x-form-input
                            label="Course Name"
                            name="name"
                            type="text"
                            value="{{ old('name', $course->name) }}"
                            required
                            autofocus
                        />

                        <x-form-input
                            label="Duration"
                            name="duration"
                            type="text"
                            value="{{ old('duration', $course->duration) }}"
                            required
                        />

                        <x-form-input
                            label="Course Fee"
                            name="fee"
                            type="number"
                            value="{{ old('fee', $course->fee) }}"
                            step="0.01"
                            min="0"
                            required
                        />

                        <x-form-select label="Difficulty" name="difficulty" required>
                            @foreach (['Easy', 'Medium', 'Hard'] as $level)
                                <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>
                                    {{ $level }}
                                </option>
                            @endforeach
                        </x-form-select>

                        <div class="md:col-span-2">
                            <x-form-textarea label="Description" name="description">{{ old('description', $course->description) }}</x-form-textarea>
                        </div>

                        <div class="md:col-span-2">
                            <span class="block text-sm font-semibold text-slate-700">Status</span>

                            <input type="hidden" name="is_active" value="0">

                            <label for="is_active" class="mt-2 flex min-h-12 cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 py-2.5 transition hover:border-slate-300 hover:bg-white">
                                <input type="checkbox" id="is_active" name="is_active" value="1"
                                       @checked(old('is_active', $course->is_active ? '1' : '0') == '1')
                                       class="h-4 w-4 shrink-0 rounded border-slate-300 accent-brand-600 focus:ring-2 focus:ring-brand-500/30">
                                <span class="text-sm font-medium text-slate-700">This course is active</span>
                                <span class="ml-auto text-xs text-slate-400">Visible for enrolment</span>
                            </label>
                        </div>
                    </div>

                    <div class="mt-7 flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-55">
                            Update Course
                        </button>
                        <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
