@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Edit Course</h1>
            <p class="mt-1 text-sm text-slate-500">Update the information for {{ $course->name }}.</p>
        </div>
    </div>

    <div class="mx-auto w-full max-w-4xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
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

                    <div class="mt-2 flex min-h-11 items-center gap-3 rounded-lg border border-slate-300 bg-white px-3 py-2.5">
                        <input type="checkbox" id="is_active" name="is_active" value="1"
                               @checked(old('is_active', $course->is_active ? '1' : '0') == '1')
                               class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-2 focus:ring-blue-500/30">
                        <label for="is_active" class="text-sm font-medium text-slate-700">This course is active</label>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:items-center">
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 disabled:cursor-not-allowed disabled:opacity-55">
                    Update Course
                </button>
                <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400/40">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
