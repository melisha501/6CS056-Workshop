@extends('layouts.app')

@section('title', 'Course Management')

@section('content')
    @php
        $totalCourses = $courses->count();
        $activeCourses = $courses->where('is_active', true)->count();
        $inactiveCourses = $courses->where('is_active', false)->count();
        $portfolioValue = $courses->sum(fn ($course) => (float) $course->fee);

        $difficultyClasses = [
            'easy' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10',
            'medium' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/10',
            'hard' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/10',
        ];
    @endphp

    <div class="space-y-6">
        <section class="overflow-hidden rounded-3xl border border-brand-100 bg-brand-950 px-6 py-8 text-white shadow-sm sm:px-8 sm:py-10">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-brand-200">Workspace overview</p>
                    <h1 class="mt-4 text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">Course Management</h1>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300 sm:text-base">
                        Welcome back, {{ auth()->user()->name }}. Review your training portfolio, monitor course status and keep every programme up to date.
                    </p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row lg:shrink-0">
                    <a href="{{ route('courses.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-brand-950 shadow-sm transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/60 focus-visible:ring-offset-2 focus-visible:ring-offset-brand-950">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Add New Course
                    </a>

                    <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:border-white/40 hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/60 focus-visible:ring-offset-2 focus-visible:ring-offset-brand-950">
                        Students
                    </a>
                </div>
            </div>
        </section>

        <section aria-label="Course statistics" class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total courses</p>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">{{ $totalCourses }}</p>
                <p class="mt-1 text-xs text-slate-500">Programmes in your workspace</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Active</p>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m5 12 4.5 4.5L19 7" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">{{ $activeCourses }}</p>
                <p class="mt-1 text-xs text-slate-500">Ready for enrolment</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Inactive</p>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M5 12h14" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">{{ $inactiveCourses }}</p>
                <p class="mt-1 text-xs text-slate-500">Currently unavailable</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Portfolio value</p>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-violet-50 text-violet-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">{{ number_format($portfolioValue, 2) }}</p>
                <p class="mt-1 text-xs text-slate-500">Total listed course fees</p>
            </div>
        </section>

        <section aria-label="Quick navigation" class="grid gap-4 md:grid-cols-2">
            <a href="#course-directory" class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-100">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-slate-900">Courses</span>
                    <span class="mt-1 block text-sm text-slate-500">Review and refine your course catalogue.</span>
                </span>
                <svg class="h-4 w-4 shrink-0 text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </a>

            <a href="{{ route('students.index') }}" class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-500/40">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-700 transition group-hover:bg-sky-100">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-slate-900">Students</span>
                    <span class="mt-1 block text-sm text-slate-500">Open the student directory and records.</span>
                </span>
                <svg class="h-4 w-4 shrink-0 text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </a>
        </section>

        <section id="course-directory" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold tracking-tight text-slate-900">Course directory</h2>
                    <p class="mt-1 text-sm text-slate-500">Search, review and manage all training courses in one place.</p>
                </div>

                <div class="w-full sm:max-w-sm">
                    <label for="course-search" class="mb-2 block text-sm font-semibold text-slate-700">Search courses</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m20 20-3.5-3.5" />
                            </svg>
                        </span>
                        <input
                            type="search"
                            id="course-search"
                            placeholder="Search by course name..."
                            autocomplete="off"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 py-2.5 pl-10 pr-3.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                        >
                    </div>
                    <p id="course-search-status" class="mt-2 min-h-5 text-xs text-slate-500" aria-live="polite"></p>
                </div>
            </div>

            <div class="mt-5 hidden overflow-x-auto rounded-xl border border-slate-200 lg:block">
                <table class="w-full min-w-[900px] border-collapse text-left text-sm">
                    <thead class="bg-slate-50/90">
                        <tr>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">ID</th>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Name</th>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Description</th>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Duration</th>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Fee</th>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Difficulty</th>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="course-results" class="divide-y divide-slate-100">
                        @forelse ($courses as $course)
                            <tr class="transition-colors hover:bg-slate-50/70">
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex min-w-9 items-center justify-center rounded-lg bg-brand-50 px-2 py-1 text-xs font-bold text-brand-700">{{ $course->id }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-slate-900">{{ $course->name }}</td>
                                <td class="px-4 py-3.5 text-slate-600">{{ $course->description ? \Illuminate\Support\Str::limit($course->description, 70) : 'N/A' }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">{{ $course->duration }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">{{ number_format((float) $course->fee, 2) }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $difficultyClasses[strtolower($course->difficulty)] ?? 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-500/10' }}">
                                        {{ $course->difficulty }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10' : 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-500/10' }}">
                                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex flex-wrap items-center gap-2 whitespace-nowrap">
                                        <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center justify-center rounded-lg bg-brand-50 px-2.5 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/30">
                                            View
                                        </a>

                                        <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500/30">
                                            Edit
                                        </a>

                                        <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Delete this course? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/30">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">No courses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div id="course-cards" class="mt-5 grid gap-3 lg:hidden">
                @forelse ($courses as $course)
                    <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex min-w-8 items-center justify-center rounded-lg bg-brand-50 px-2 py-0.5 text-xs font-bold text-brand-700">{{ $course->id }}</span>
                                    <h3 class="text-sm font-semibold text-slate-900 [overflow-wrap:anywhere]">{{ $course->name }}</h3>
                                </div>
                                <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $course->description ? \Illuminate\Support\Str::limit($course->description, 90) : 'N/A' }}</p>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <dt class="text-xs text-slate-400">Duration</dt>
                                <dd class="mt-0.5 font-medium text-slate-700">{{ $course->duration }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-400">Fee</dt>
                                <dd class="mt-0.5 font-medium text-slate-700">{{ number_format((float) $course->fee, 2) }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-400">Difficulty</dt>
                                <dd class="mt-0.5">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $difficultyClasses[strtolower($course->difficulty)] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ $course->difficulty }}
                                    </span>
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-4 grid grid-cols-3 gap-2 border-t border-slate-100 pt-4">
                            <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center justify-center rounded-lg bg-brand-50 px-3 py-2 text-xs font-semibold text-brand-700 transition hover:bg-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/30">View</a>
                            <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500/30">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Delete this course? This action cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/30">Delete</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/60 px-4 py-10 text-center text-sm text-slate-500">
                        No courses found.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <script>
        (function () {
            const searchInput = document.getElementById('course-search');
            const resultsBody = document.getElementById('course-results');
            const cardsBody = document.getElementById('course-cards');
            const status = document.getElementById('course-search-status');
            const searchUrl = @json(route('courses.search'));
            const csrfToken = @json(csrf_token());

            let debounceTimer = null;
            let courseController = null;

            const difficultyStyles = {
                easy: 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10',
                medium: 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/10',
                hard: 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/10'
            };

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

                return number.toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function limitText(value, maxLength) {
                const text = String(value ?? '');
                if (text.length <= maxLength) {
                    return text;
                }

                return text.slice(0, maxLength) + '...';
            }

            function courseUrls(course) {
                const showUrl = @json(url('/courses')) + '/' + encodeURIComponent(course.id);

                return {
                    show: showUrl,
                    edit: showUrl + '/edit'
                };
            }

            function badgeClass(value) {
                return difficultyStyles[String(value ?? '').toLowerCase()]
                    ?? 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-500/10';
            }

            function statusBadge(isActive) {
                return isActive
                    ? '<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10">Active</span>'
                    : '<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-500/10">Inactive</span>';
            }

            function tableActions(urls) {
                return `
                    <div class="flex flex-wrap items-center gap-2 whitespace-nowrap">
                        <a href="${urls.show}" class="inline-flex items-center justify-center rounded-lg bg-brand-50 px-2.5 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/30">View</a>
                        <a href="${urls.edit}" class="inline-flex items-center justify-center rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500/30">Edit</a>
                        <form action="${urls.show}" method="POST" onsubmit="return confirm('Delete this course? This action cannot be undone.');">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/30">Delete</button>
                        </form>
                    </div>
                `;
            }

            function cardActions(urls) {
                return `
                    <div class="mt-4 grid grid-cols-3 gap-2 border-t border-slate-100 pt-4">
                        <a href="${urls.show}" class="inline-flex items-center justify-center rounded-lg bg-brand-50 px-3 py-2 text-xs font-semibold text-brand-700 transition hover:bg-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/30">View</a>
                        <a href="${urls.edit}" class="inline-flex items-center justify-center rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500/30">Edit</a>
                        <form action="${urls.show}" method="POST" onsubmit="return confirm('Delete this course? This action cannot be undone.');">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="w-full rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/30">Delete</button>
                        </form>
                    </div>
                `;
            }

            function buildTableRow(course) {
                const urls = courseUrls(course);
                const difficulty = String(course.difficulty ?? '');
                const description = course.description ? limitText(course.description, 70) : 'N/A';

                return `
                    <tr class="transition-colors hover:bg-slate-50/70">
                        <td class="px-4 py-3.5">
                            <span class="inline-flex min-w-9 items-center justify-center rounded-lg bg-brand-50 px-2 py-1 text-xs font-bold text-brand-700">${escapeHtml(course.id)}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-slate-900">${escapeHtml(course.name)}</td>
                        <td class="px-4 py-3.5 text-slate-600">${escapeHtml(description)}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">${escapeHtml(course.duration)}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">${formatFee(course.fee)}</td>
                        <td class="whitespace-nowrap px-4 py-3.5">
                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ${badgeClass(difficulty)}">${escapeHtml(difficulty)}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5">${statusBadge(course.is_active)}</td>
                        <td class="px-4 py-3.5">${tableActions(urls)}</td>
                    </tr>
                `;
            }

            function buildCourseCard(course) {
                const urls = courseUrls(course);
                const difficulty = String(course.difficulty ?? '');
                const description = course.description ? limitText(course.description, 90) : 'N/A';

                return `
                    <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex min-w-8 items-center justify-center rounded-lg bg-brand-50 px-2 py-0.5 text-xs font-bold text-brand-700">${escapeHtml(course.id)}</span>
                                    <h3 class="text-sm font-semibold text-slate-900 [overflow-wrap:anywhere]">${escapeHtml(course.name)}</h3>
                                </div>
                                <p class="mt-2 text-sm leading-relaxed text-slate-500">${escapeHtml(description)}</p>
                            </div>
                            ${statusBadge(course.is_active)}
                        </div>

                        <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <dt class="text-xs text-slate-400">Duration</dt>
                                <dd class="mt-0.5 font-medium text-slate-700">${escapeHtml(course.duration)}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-400">Fee</dt>
                                <dd class="mt-0.5 font-medium text-slate-700">${formatFee(course.fee)}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-400">Difficulty</dt>
                                <dd class="mt-0.5">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ${badgeClass(difficulty)}">${escapeHtml(difficulty)}</span>
                                </dd>
                            </div>
                        </dl>

                        ${cardActions(urls)}
                    </article>
                `;
            }

            function renderEmpty(message, tone) {
                const textClass = tone === 'error' ? 'text-rose-600' : 'text-slate-500';

                resultsBody.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-sm ${textClass}">${message}</td>
                    </tr>
                `;
                cardsBody.innerHTML = `
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/60 px-4 py-10 text-center text-sm ${textClass}">
                        ${message}
                    </div>
                `;
            }

            function renderCourses(courses) {
                if (!Array.isArray(courses) || courses.length === 0) {
                    renderEmpty('No courses found.', 'muted');
                    return;
                }

                resultsBody.innerHTML = courses.map(buildTableRow).join('');
                cardsBody.innerHTML = courses.map(buildCourseCard).join('');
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

                    renderCourses(await response.json());
                    status.textContent = '';
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Course search failed:', error);
                    status.textContent = 'Unable to load courses right now. Please try again.';
                    renderEmpty('Unable to load courses.', 'error');
                }
            }

            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(searchCourses, 300);
            });
        })();
    </script>
@endsection
