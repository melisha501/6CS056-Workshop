@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="page-head">
        <div>
            <h1>Edit Course</h1>
            <p class="muted">Update the information for {{ $course->name }}.</p>
        </div>
    </div>

    <div class="card">
        @include('partials.errors')

        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field @error('name') has-error @enderror">
                    <label for="name">Course Name</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $course->name) }}" required autofocus>
                    @error('name')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field @error('duration') has-error @enderror">
                    <label for="duration">Duration (weeks)</label>
                    <input type="number" id="duration" name="duration"
                           value="{{ old('duration', $course->duration) }}" min="1" step="1" required>
                    @error('duration')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field @error('fee') has-error @enderror">
                    <label for="fee">Course Fee</label>
                    <input type="number" id="fee" name="fee"
                           value="{{ old('fee', $course->fee) }}" step="0.01" min="0" required>
                    @error('fee')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field @error('difficulty') has-error @enderror">
                    <label for="difficulty">Difficulty</label>
                    <select id="difficulty" name="difficulty" required>
                        @foreach (['Easy', 'Medium', 'Hard'] as $level)
                            <option value="{{ $level }}"
                                    @selected(old('difficulty', $course->difficulty) === $level)>
                                {{ $level }}
                            </option>
                        @endforeach
                    </select>
                    @error('difficulty')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field field-full @error('description') has-error @enderror">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea>
                    @error('description')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field field-full">
                    <label>Status</label>

                    <input type="hidden" name="is_active" value="0">

                    <div class="checkbox-control">
                        <input type="checkbox" id="is_active" name="is_active" value="1"
                               @checked(old('is_active', $course->is_active ? '1' : '0') == '1')>
                        <label for="is_active">This course is active</label>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Course</button>
                <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
