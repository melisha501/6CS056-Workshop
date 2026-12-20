@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Edit Student</h1>
            <p class="mt-1 text-sm text-slate-500">Update the information for {{ $student->name }}.</p>
        </div>
    </div>

    <div class="mx-auto w-full max-w-4xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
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
                    <x-form-textarea label="Address" name="address">{{ old('address', $student->address) }}</x-form-textarea>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:items-center">
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 disabled:cursor-not-allowed disabled:opacity-55">
                    Update Student
                </button>
                <a href="{{ route('students.show', $student) }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400/40">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
