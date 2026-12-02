@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $student->name }}</h1>
            <p class="muted">Student record #{{ $student->id }}</p>
        </div>

        <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">
            Edit Student
        </a>
    </div>

    <div class="card">
        <dl class="detail-grid">
            <div class="detail-item">
                <dt class="detail-label">Student ID</dt>
                <dd class="detail-value">#{{ $student->id }}</dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">Full Name</dt>
                <dd class="detail-value">{{ $student->name }}</dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">Email Address</dt>
                <dd class="detail-value">
                    <a href="mailto:{{ $student->email }}">{{ $student->email }}</a>
                </dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">Phone Number</dt>
                <dd class="detail-value">{{ $student->phone }}</dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">Date of Birth</dt>
                <dd class="detail-value">
                    {{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}
                </dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">Age</dt>
                <dd class="detail-value">
                    {{ $student->age !== null ? $student->age.' years old' : 'Not available' }}
                </dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">Last Updated</dt>
                <dd class="detail-value">{{ $student->updated_at?->format('d M Y, H:i') }}</dd>
            </div>

            <div class="detail-item full">
                <dt class="detail-label">Address</dt>
                <dd class="detail-value">
                    @if ($student->address)
                        {!! nl2br(e($student->address)) !!}
                    @else
                        Not provided
                    @endif
                </dd>
            </div>
        </dl>

        <div class="actions-footer">
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">Edit Student</a>

            <form action="{{ route('students.destroy', $student) }}" method="POST"
                  onsubmit="return confirm('Delete this student? This action cannot be undone.');">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">Delete Student</button>
            </form>
        </div>
    </div>
@endsection
