@extends('layouts.app')

@section('title', 'Course Management')

@section('content')
    @php
        $difficultyClasses = [
            'easy' => 'bg-emerald-50 text-emerald-700',
            'medium' => 'bg-amber-50 text-amber-700',
            'hard' => 'bg-red-50 text-red-700',
        ];
    @endphp

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Course Management</h1>
            <p class="mt-1 text-sm text-slate-500">View, manage and maintain all training courses.</p>
        </div>

        <a href="{{ route('courses.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
            <span aria-hidden="true">+</span> Add New Course
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-4">
            <label for="course-search" class="mb-2 block text-sm font-semibold text-slate-700">Search courses</label>
            <input
                type="text"
                id="course-search"
                placeholder="Search by course name..."
                autocomplete="off"
                class="w-full max-w-sm rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/25"
            >
            <p id="course-search-status" class="mt-2 min-h-5 text-sm text-slate-500" aria-live="polite"></p>
        </div>

        <div class="overflow-x-auto rounded-lg border border-slate-200">
            <table class="w-full min-w-[900px] border-collapse text-left text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">ID</th>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Name</th>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Description</th>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Duration</th>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Fee</th>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Difficulty</th>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results">
                    @forelse ($courses as $course)
                        <tr class="transition hover:bg-slate-50">
                            <td class="border-b border-slate-200 px-4 py-3">
                                <span class="inline-flex min-w-9 items-center justify-center rounded-full bg-blue-50 px-2 py-1 text-xs font-bold text-blue-700">{{ $course->id }}</span>
                            </td>
                            <td class="whitespace-nowrap border-b border-slate-200 px-4 py-3 font-semibold text-slate-900">{{ $course->name }}</td>
                            <td class="border-b border-slate-200 px-4 py-3 text-slate-600">{{ $course->description ? \Illuminate\Support\Str::limit($course->description, 70) : 'N/A' }}</td>
                            <td class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-slate-600">{{ $course->duration }}</td>
                            <td class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-slate-600">{{ number_format((float) $course->fee, 2) }}</td>
                            <td class="whitespace-nowrap border-b border-slate-200 px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $difficultyClasses[strtolower($course->difficulty)] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $course->difficulty }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap border-b border-slate-200 px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="border-b border-slate-200 px-4 py-3">
                                <div class="flex flex-wrap items-center gap-2 whitespace-nowrap">
                                    <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center justify-center rounded-md bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-md bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
                                        Edit
                                    </a>

                                    <form action="{{ route('courses.destroy', $course) }}" method="POST"
                                          onsubmit="return confirm('Delete this course? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500/30">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-sm text-slate-500">No courses found.</td>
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
                const difficultyStyles = {
                    easy: 'bg-emerald-50 text-emerald-700',
                    medium: 'bg-amber-50 text-amber-700',
                    hard: 'bg-red-50 text-red-700'
                };
                const difficultyClass = difficultyStyles[difficulty.toLowerCase()] ?? 'bg-slate-100 text-slate-600';
                const statusBadge = course.is_active
                    ? '<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700">Active</span>'
                    : '<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold bg-slate-100 text-slate-600">Inactive</span>';
                const showUrl = @json(url('/courses')) + '/' + encodeURIComponent(course.id);
                const editUrl = showUrl + '/edit';

                return `
                    <tr class="transition hover:bg-slate-50">
                        <td class="border-b border-slate-200 px-4 py-3">
                            <span class="inline-flex min-w-9 items-center justify-center rounded-full bg-blue-50 px-2 py-1 text-xs font-bold text-blue-700">${escapeHtml(course.id)}</span>
                        </td>
                        <td class="whitespace-nowrap border-b border-slate-200 px-4 py-3 font-semibold text-slate-900">${escapeHtml(course.name)}</td>
                        <td class="border-b border-slate-200 px-4 py-3 text-slate-600">${escapeHtml(description)}</td>
                        <td class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-slate-600">${escapeHtml(course.duration)}</td>
                        <td class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-slate-600">${formatFee(course.fee)}</td>
                        <td class="whitespace-nowrap border-b border-slate-200 px-4 py-3">
                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ${difficultyClass}">${escapeHtml(difficulty)}</span>
                        </td>
                        <td class="whitespace-nowrap border-b border-slate-200 px-4 py-3">${statusBadge}</td>
                        <td class="border-b border-slate-200 px-4 py-3">
                            <div class="flex flex-wrap items-center gap-2 whitespace-nowrap">
                                <a href="${showUrl}" class="inline-flex items-center justify-center rounded-md bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500/30">View</a>
                                <a href="${editUrl}" class="inline-flex items-center justify-center rounded-md bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">Edit</a>
                                <form action="${showUrl}" method="POST" onsubmit="return confirm('Delete this course? This action cannot be undone.');">
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500/30">Delete</button>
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
                            <td colspan="8" class="px-4 py-8 text-center text-sm text-slate-500">No courses found.</td>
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
                            <td colspan="8" class="px-4 py-8 text-center text-sm text-red-600">Unable to load courses.</td>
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
