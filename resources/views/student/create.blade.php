@extends('layouts.app')

@section('title', 'Add New Student')

@section('content')
    <div class="page-head">
        <div>
            <h1>Add New Student</h1>
            <p class="muted">Enter the student's information below.</p>
        </div>
    </div>

    <div class="card">
        @include('partials.errors')

        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="field @error('name') has-error @enderror">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           placeholder="e.g. Jane Smith" required autofocus>
                    @error('name')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field @error('email') has-error @enderror">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           placeholder="e.g. jane@example.com" required>
                    @error('email')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field @error('phone') has-error @enderror">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                           placeholder="e.g. 07123 456789" required>
                    @error('phone')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field @error('date_of_birth') has-error @enderror">
                    <label for="date_of_birth">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth"
                           value="{{ old('date_of_birth') }}" max="{{ date('Y-m-d') }}">
                    @error('date_of_birth')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field field-full @error('address') has-error @enderror">
                    <label for="address">Address</label>
                    <textarea id="address" name="address"
                              placeholder="Enter the student's address (optional)">{{ old('address') }}</textarea>
                    @error('address')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Student</button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
