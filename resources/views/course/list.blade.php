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
        <div style="margin-bottom: 16px;">
            <label for="course-search" style="display:block; font-size:0.88rem; font-weight:700; color:#334155; margin-bottom:6px;">Search courses</label>
            <input
                type="text"
                id="course-search"
                placeholder="Search by course name..."
                autocomplete="off"
                style="width:100%; max-width:360px; padding:11px 13px; border:1px solid #cbd5e1; border-radius:9px; font:inherit; font-size:0.95rem;"
            >
            <p id="course-search-status" class="muted" style="margin-top:8px; min-height:1.2em;" aria-live="polite"></p>
        </div>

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

                <tbody id="course-results">
                    @forelse ($courses as $course)
                        <tr>
                            <td><span class="id-badge">{{ $course->id }}</span></td>
                            <td><strong>{{ $course->name }}</strong></td>
                            <td>{{ $course->description ? \Illuminate\Support\Str::limit($course->description, 70) : 'N/A' }}</td>
                            <td>{{ $course->duration }}</td>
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
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center; padding: 28px; color:#64748b;">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        (function () {
            const searchInput = document.getElementById('course-search');
            const resultsBody = document.getElementById('course-results');
            const status = document.getElementById('course-search-status');
            const searchUrl = @json(route('courses.search'));
            const csrfToken = @json(csrf_token());

            let debounceTimer = null;
            let courseController = null;

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function formatFee(value) {
                const number = Number(value);
                if (Number.isNaN(number)) {
                    return escapeHtml(value ?? '');
                }
                return number.toFixed(2);
            }

            function limitText(value, maxLength) {
                const text = String(value ?? '');
                if (text.length <= maxLength) {
                    return text;
                }
                return text.slice(0, maxLength) + '...';
            }

            function buildTableRow(course) {
                const description = course.description ? limitText(course.description, 70) : 'N/A';
                const difficulty = String(course.difficulty ?? '');
                const difficultyClass = 'badge-' + difficulty.toLowerCase();
                const statusBadge = course.is_active
                    ? '<span class="badge badge-active">Active</span>'
                    : '<span class="badge badge-inactive">Inactive</span>';
                const showUrl = @json(url('/courses')) + '/' + encodeURIComponent(course.id);
                const editUrl = showUrl + '/edit';

                return `
                    <tr>
                        <td><span class="id-badge">${escapeHtml(course.id)}</span></td>
                        <td><strong>${escapeHtml(course.name)}</strong></td>
                        <td>${escapeHtml(description)}</td>
                        <td>${escapeHtml(course.duration)}</td>
                        <td>${formatFee(course.fee)}</td>
                        <td><span class="badge ${escapeHtml(difficultyClass)}">${escapeHtml(difficulty)}</span></td>
                        <td>${statusBadge}</td>
                        <td>
                            <div class="actions">
                                <a href="${showUrl}" class="btn btn-link btn-link-view">View</a>
                                <a href="${editUrl}" class="btn btn-link btn-link-edit">Edit</a>
                                <form action="${showUrl}" method="POST" onsubmit="return confirm('Delete this course? This action cannot be undone.');">
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-link btn-link-delete">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            }

            function renderCourses(courses) {
                if (!Array.isArray(courses) || courses.length === 0) {
                    resultsBody.innerHTML = `
                        <tr>
                            <td colspan="8" style="text-align:center; padding: 28px; color:#64748b;">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                resultsBody.innerHTML = courses.map(buildTableRow).join('');
            }

            async function searchCourses() {
                const searchTerm = searchInput.value.trim();

                if (courseController) {
                    courseController.abort();
                }

                courseController = new AbortController();

                const params = new URLSearchParams();
                if (searchTerm !== '') {
                    params.set('search', searchTerm);
                }

                const url = params.toString() ? `${searchUrl}?${params.toString()}` : searchUrl;
                status.textContent = 'Loading courses...';

                try {
                    const response = await fetch(url, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        signal: courseController.signal
                    });

                    if (!response.ok) {
                        throw new Error(`Server returned ${response.status}`);
                    }

                    const courses = await response.json();
                    renderCourses(courses);
                    status.textContent = '';
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Course search failed:', error);
                    status.textContent = 'Unable to load courses right now. Please try again.';
                    resultsBody.innerHTML = `
                        <tr>
                            <td colspan="8" style="text-align:center; padding: 28px; color:#b91c1c;">Unable to load courses.</td>
                        </tr>
                    `;
                }
            }

            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    searchCourses();
                }, 300);
            });
        })();
    </script>
@endsection
