@extends('layouts.app')

@section('title', 'Log In')

@section('content')
    <div class="page-head">
        <div>
            <h1>Log in</h1>
            <p class="muted">Sign in to manage courses and students.</p>
        </div>
    </div>

    <div class="card" style="max-width: 560px;">
        @include('partials.errors')

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <div class="form-grid" style="grid-template-columns: 1fr;">
                <div class="field @error('email') has-error @enderror">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                </div>

                <div class="field @error('password') has-error @enderror">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Log in</button>
                <a href="{{ route('register') }}" class="btn btn-secondary">Create an account</a>
            </div>
        </form>
    </div>
@endsection
