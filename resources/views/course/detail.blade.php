@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $course->name }}</h1>
            <p class="muted">Course record #{{ $course->id }}</p>
        </div>

        <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">
            Edit Course
        </a>
    </div>

    <div class="card">
        <dl class="detail-grid">
            <div class="detail-item">
                <dt class="detail-label">Course ID</dt>
                <dd class="detail-value">#{{ $course->id }}</dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">Course Name</dt>
                <dd class="detail-value">{{ $course->name }}</dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">Duration</dt>
                <dd class="detail-value">
                    {{ $course->duration }} {{ $course->duration == 1 ? 'week' : 'weeks' }}
                </dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">Course Fee</dt>
                <dd class="detail-value">{{ number_format((float) $course->fee, 2) }}</dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">Difficulty</dt>
                <dd class="detail-value">
                    <span class="badge badge-{{ strtolower($course->difficulty) }}">
                        {{ $course->difficulty }}
                    </span>
                </dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">Status</dt>
                <dd class="detail-value">
                    @if ($course->is_active)
                        <span class="badge badge-active">Active</span>
                    @else
                        <span class="badge badge-inactive">Inactive</span>
                    @endif
                </dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">Last Updated</dt>
                <dd class="detail-value">{{ $course->updated_at?->format('d M Y, H:i') }}</dd>
            </div>

            <div class="detail-item full">
                <dt class="detail-label">Description</dt>
                <dd class="detail-value">
                    @if ($course->description)
                        {!! nl2br(e($course->description)) !!}
                    @else
                        Not provided
                    @endif
                </dd>
            </div>
        </dl>

        <div class="actions-footer">
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">Edit Course</a>

            <form action="{{ route('courses.destroy', $course) }}" method="POST"
                  onsubmit="return confirm('Delete this course? This action cannot be undone.');">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">Delete Course</button>
            </form>
        </div>
    </div>
@endsection
