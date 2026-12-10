@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="page-head">
        <div>
            <h1>Register</h1>
            <p class="muted">Create an account to access the training institute system.</p>
        </div>
    </div>

    <div class="card" style="max-width: 560px;">
        @include('partials.errors')

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="form-grid" style="grid-template-columns: 1fr;">
                <div class="field @error('name') has-error @enderror">
                    <label for="name">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                </div>

                <div class="field @error('email') has-error @enderror">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                </div>

                <div class="field @error('password') has-error @enderror">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password">
                </div>

                <div class="field">
                    <label for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Register</button>
                <a href="{{ route('login') }}" class="btn btn-secondary">Already have an account?</a>
            </div>
        </form>
    </div>
@endsection
