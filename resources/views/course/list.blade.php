@extends('layouts.app')

@section('title', 'Course Management')

@section('content')
    <div class="page-head">
        <div>
            <h1>Course Management</h1>
            <p class="muted">View, manage and maintain all training courses.</p>
        </div>

        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            <span aria-hidden="true">+</span> Add New Course
        </a>
    </div>

    <div class="card">
        @if ($courses->isEmpty())
            <div class="empty-state">
                <div class="empty-icon" aria-hidden="true">0</div>
                <h2>No courses available yet</h2>
                <p>Add your first course to get started with the course management system.</p>
                <a href="{{ route('courses.create') }}" class="btn btn-primary">
                    Add New Course
                </a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Description</th>
                            <th scope="col">Duration</th>
                            <th scope="col">Fee</th>
                            <th scope="col">Difficulty</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($courses as $course)
                            <tr>
                                <td><span class="id-badge">{{ $course->id }}</span></td>
                                <td><strong>{{ $course->name }}</strong></td>
                                <td>{{ $course->description ? \Illuminate\Support\Str::limit($course->description, 70) : 'N/A' }}</td>
                                <td>
                                    {{ $course->duration }} {{ $course->duration == 1 ? 'week' : 'weeks' }}
                                </td>
                                <td>{{ number_format((float) $course->fee, 2) }}</td>
                                <td>
                                    <span class="badge badge-{{ strtolower($course->difficulty) }}">
                                        {{ $course->difficulty }}
                                    </span>
                                </td>
                                <td>
                                    @if ($course->is_active)
                                        <span class="badge badge-active">Active</span>
                                    @else
                                        <span class="badge badge-inactive">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('courses.show', $course) }}" class="btn btn-link btn-link-view">
                                            View
                                        </a>

                                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-link btn-link-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('courses.destroy', $course) }}" method="POST"
                                              onsubmit="return confirm('Delete this course? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-link btn-link-delete">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
