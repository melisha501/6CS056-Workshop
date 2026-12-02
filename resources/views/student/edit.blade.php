@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="page-head">
        <div>
            <h1>Edit Student</h1>
            <p class="muted">Update the information for {{ $student->name }}.</p>
        </div>
    </div>

    <div class="card">
        @include('partials.errors')

        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field @error('name') has-error @enderror">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $student->name) }}" required autofocus>
                    @error('name')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field @error('email') has-error @enderror">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email', $student->email) }}" required>
                    @error('email')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field @error('phone') has-error @enderror">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone"
                           value="{{ old('phone', $student->phone) }}" required>
                    @error('phone')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field @error('date_of_birth') has-error @enderror">
                    <label for="date_of_birth">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth"
                           value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
                           max="{{ date('Y-m-d') }}">
                    @error('date_of_birth')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field field-full @error('address') has-error @enderror">
                    <label for="address">Address</label>
                    <textarea id="address" name="address">{{ old('address', $student->address) }}</textarea>
                    @error('address')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Student</button>
                <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
