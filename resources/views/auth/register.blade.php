@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="mx-auto w-full max-w-md">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Register</h1>
            <p class="mt-1 text-sm text-slate-500">Create an account to access the training institute system.</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @include('partials.errors')

            <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                @csrf

                <x-form-input
                    label="Name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                />

                <x-form-input
                    label="Email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                />

                <x-form-input
                    label="Password"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                />

                <x-form-input
                    label="Confirm password"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                />

                <div class="flex flex-col gap-3 border-t border-slate-200 pt-5 sm:flex-row">
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 disabled:cursor-not-allowed disabled:opacity-55 sm:flex-1">
                        Register
                    </button>
                    <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400/40 sm:flex-1">
                        Already have an account?
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
