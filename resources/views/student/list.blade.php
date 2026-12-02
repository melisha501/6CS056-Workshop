@extends('layouts.app')

@section('title', 'Student Management System')

@section('content')
    <div class="page-head">
        <div>
            <h1>Student Management System</h1>
            <p class="muted">View, manage and maintain all registered students.</p>
        </div>

        <a href="{{ route('students.create') }}" class="btn btn-primary">
            <span aria-hidden="true">+</span> Add New Student
        </a>
    </div>

    <div class="card">
        @if ($students->isEmpty())
            <div class="empty-state">
                <div class="empty-icon" aria-hidden="true">0</div>
                <h2>No students registered yet</h2>
                <p>Add your first student to get started with the student management system.</p>
                <a href="{{ route('students.create') }}" class="btn btn-primary">
                    Add New Student
                </a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Address</th>
                            <th scope="col">Date of Birth</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td><span class="id-badge">{{ $student->id }}</span></td>
                                <td><strong>{{ $student->name }}</strong></td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->phone }}</td>
                                <td>{{ $student->address ?? 'N/A' }}</td>
                                <td>{{ $student->date_of_birth?->format('d M Y') ?? 'N/A' }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('students.show', $student) }}" class="btn btn-link btn-link-view">
                                            View
                                        </a>

                                        <a href="{{ route('students.edit', $student) }}" class="btn btn-link btn-link-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('students.destroy', $student) }}" method="POST"
                                              onsubmit="return confirm('Delete this student? This action cannot be undone.');">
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
