@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <div class="page-head">
        <div>
            <h1>Training Institute Management System</h1>
            <p class="muted">Manage courses and student records securely in one place.</p>
        </div>
    </div>

    <div class="card" style="max-width: 760px;">
        <h2 style="margin-top: 0;">Welcome</h2>
        <p class="muted">
            Log in to manage your courses and students, or create a new account to get started.
        </p>

        <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 24px;">
            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
            <a href="{{ route('register') }}" class="btn btn-secondary">Register</a>
        </div>
    </div>
@endsection
