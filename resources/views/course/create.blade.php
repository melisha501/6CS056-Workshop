@extends('layouts.app')

@section('title', 'Add New Course')

@section('content')
    <div class="page-head">
        <div>
            <h1>Add New Course</h1>
            <p class="muted">Enter the course information below.</p>
        </div>
    </div>

    <div class="card">
        @include('partials.errors')

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="field @error('name') has-error @enderror">
                    <label for="name">Course Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           placeholder="e.g. Introduction to Web Development" required autofocus>
                    @error('name')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field @error('duration') has-error @enderror">
                    <label for="duration">Duration (weeks)</label>
                    <input type="number" id="duration" name="duration" value="{{ old('duration') }}"
                           placeholder="e.g. 12" min="1" step="1" required>
                    @error('duration')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field @error('fee') has-error @enderror">
                    <label for="fee">Course Fee</label>
                    <input type="number" id="fee" name="fee" value="{{ old('fee') }}"
                           placeholder="e.g. 250.00" step="0.01" min="0" required>
                    @error('fee')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field @error('difficulty') has-error @enderror">
                    <label for="difficulty">Difficulty</label>
                    <select id="difficulty" name="difficulty" required>
                        <option value="" disabled @selected(old('difficulty') === null)>Select difficulty</option>
                        @foreach (['Easy', 'Medium', 'Hard'] as $level)
                            <option value="{{ $level }}" @selected(old('difficulty') === $level)>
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
                    <textarea id="description" name="description"
                              placeholder="Describe the course (optional)">{{ old('description') }}</textarea>
                    @error('description')
                        <span class="hint">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field field-full">
                    <label>Status</label>

                    <input type="hidden" name="is_active" value="0">

                    <div class="checkbox-control">
                        <input type="checkbox" id="is_active" name="is_active" value="1"
                               @checked(old('is_active', '1') == '1')>
                        <label for="is_active">This course is active</label>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Course</button>
                <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
