@extends('layouts.app')

@section('title', 'Student Management System')

@section('content')
    <div class="space-y-6">
        <section class="overflow-hidden rounded-3xl border border-sky-100 bg-white shadow-sm">
            <div class="bg-brand-950 px-6 py-8 text-white sm:px-8 sm:py-10">
                <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-sky-200">Student workspace</p>
                        <h1 class="mt-4 text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">Student Management System</h1>
                        <p class="mt-3 text-sm leading-relaxed text-slate-300 sm:text-base">
                            Find, review and maintain every learner record from a single, organized directory.
                        </p>
                    </div>

                    <a href="{{ route('students.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-brand-950 shadow-sm transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/60 focus-visible:ring-offset-2 focus-visible:ring-offset-brand-950">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Add New Student
                    </a>
                </div>
            </div>

            <div class="grid gap-4 px-6 py-5 sm:grid-cols-3 sm:px-8">
                <div class="flex items-start gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-3.5-3.5" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Instant search</p>
                        <p class="mt-0.5 text-xs text-slate-500">Filter by name, email or phone number.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-sky-50 text-sky-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="3" width="16" height="18" rx="2" />
                            <path d="M8 7h8M8 11h8M8 15h5" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Clear records</p>
                        <p class="mt-0.5 text-xs text-slate-500">Review learner details without clutter.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-violet-50 text-violet-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Simple management</p>
                        <p class="mt-0.5 text-xs text-slate-500">Create, edit and remove records with care.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold tracking-tight text-slate-900">Student directory</h2>
                    <p class="mt-1 text-sm text-slate-500">Search and manage registered learners.</p>
                </div>

                <div class="w-full sm:max-w-sm">
                    <label for="student-search" class="mb-2 block text-sm font-semibold text-slate-700">Search students</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m20 20-3.5-3.5" />
                            </svg>
                        </span>
                        <input
                            type="search"
                            id="student-search"
                            placeholder="Search by name, email, or phone..."
                            autocomplete="off"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 py-2.5 pl-10 pr-3.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                        >
                    </div>
                    <p id="student-search-status" class="mt-2 min-h-5 text-xs text-slate-500" aria-live="polite"></p>
                </div>
            </div>

            <div class="mt-5 hidden overflow-x-auto rounded-xl border border-slate-200 lg:block">
                <table class="w-full min-w-[860px] border-collapse text-left text-sm">
                    <thead class="bg-slate-50/90">
                        <tr>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">ID</th>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Name</th>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Email</th>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Phone</th>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Address</th>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Date of Birth</th>
                            <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="student-table-body" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>

            <div id="student-cards" class="mt-5 grid gap-3 lg:hidden"></div>

            <div id="student-pagination" class="mt-5 flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-end">
                <span class="text-sm text-slate-500 sm:mr-auto">Page <strong id="student-page" class="font-semibold text-slate-800">1</strong></span>

                <div class="flex items-center gap-2">
                    <button type="button" id="student-previous" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40 disabled:cursor-not-allowed disabled:opacity-45">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        Previous
                    </button>

                    <button type="button" id="student-next" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40 disabled:cursor-not-allowed disabled:opacity-45">
                        Next
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                </div>
            </div>
        </section>
    </div>

    <script>
        (function () {
            let currentStudentPage = 1;
            let lastStudentPage = 1;
            let studentController = null;
            let studentSearchTimer = null;

            const studentTableBody = document.getElementById('student-table-body');
            const studentCards = document.getElementById('student-cards');
            const studentSearchInput = document.getElementById('student-search');
            const studentPreviousButton = document.getElementById('student-previous');
            const studentNextButton = document.getElementById('student-next');
            const studentPageDisplay = document.getElementById('student-page');
            const studentPagination = document.getElementById('student-pagination');
            const studentStatus = document.getElementById('student-search-status');
            const studentDataUrl = @json(route('students.data'));
            const csrfToken = @json(csrf_token());

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function formatDate(value) {
                if (!value) {
                    return 'N/A';
                }

                const date = new Date(value);
                if (Number.isNaN(date.getTime())) {
                    return escapeHtml(value);
                }

                return date.toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
            }

            function studentUrls(student) {
                const showUrl = @json(url('/students')) + '/' + encodeURIComponent(student.id);

                return {
                    show: showUrl,
                    edit: showUrl + '/edit'
                };
            }

            function tableActions(urls) {
                return `
                    <div class="flex flex-wrap items-center gap-2 whitespace-nowrap">
                        <a href="${urls.show}" class="inline-flex items-center justify-center rounded-lg bg-brand-50 px-2.5 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/30">View</a>
                        <a href="${urls.edit}" class="inline-flex items-center justify-center rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500/30">Edit</a>
                        <form action="${urls.show}" method="POST" onsubmit="return confirm('Delete this student? This action cannot be undone.');">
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
                        <form action="${urls.show}" method="POST" onsubmit="return confirm('Delete this student? This action cannot be undone.');">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="w-full rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/30">Delete</button>
                        </form>
                    </div>
                `;
            }

            function buildTableRow(student) {
                const urls = studentUrls(student);
                const address = student.address ? escapeHtml(student.address) : 'N/A';
                const dateOfBirth = formatDate(student.date_of_birth);

                return `
                    <tr class="transition-colors hover:bg-slate-50/70">
                        <td class="px-4 py-3.5">
                            <span class="inline-flex min-w-9 items-center justify-center rounded-lg bg-brand-50 px-2 py-1 text-xs font-bold text-brand-700">${escapeHtml(student.id)}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-slate-900">${escapeHtml(student.name)}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">${escapeHtml(student.email)}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3.5 text-slate-600">${address}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">${dateOfBirth}</td>
                        <td class="px-4 py-3.5">${tableActions(urls)}</td>
                    </tr>
                `;
            }

            function buildStudentCard(student) {
                const urls = studentUrls(student);
                const address = student.address ? escapeHtml(student.address) : 'N/A';
                const dateOfBirth = formatDate(student.date_of_birth);

                return `
                    <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xs font-bold text-slate-600">${escapeHtml(String(student.name ?? '').charAt(0).toUpperCase())}</span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex rounded-lg bg-brand-50 px-2 py-0.5 text-xs font-bold text-brand-700">#${escapeHtml(student.id)}</span>
                                    <h3 class="text-sm font-semibold text-slate-900 [overflow-wrap:anywhere]">${escapeHtml(student.name)}</h3>
                                </div>
                                <p class="mt-1 text-xs text-slate-500 [overflow-wrap:anywhere]">${escapeHtml(student.email)}</p>
                            </div>
                        </div>

                        <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <dt class="text-xs text-slate-400">Phone</dt>
                                <dd class="mt-0.5 font-medium text-slate-700">${escapeHtml(student.phone)}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-400">Date of Birth</dt>
                                <dd class="mt-0.5 font-medium text-slate-700">${dateOfBirth}</dd>
                            </div>
                            <div class="col-span-2">
                                <dt class="text-xs text-slate-400">Address</dt>
                                <dd class="mt-0.5 font-medium text-slate-700 [overflow-wrap:anywhere]">${address}</dd>
                            </div>
                        </dl>

                        ${cardActions(urls)}
                    </article>
                `;
            }

            function renderEmpty(message, tone) {
                const textClass = tone === 'error' ? 'text-rose-600' : 'text-slate-500';

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-sm ${textClass}">${message}</td>
                    </tr>
                `;
                studentCards.innerHTML = `
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/60 px-4 py-10 text-center text-sm ${textClass}">
                        ${message}
                    </div>
                `;
            }

            function renderStudents(data) {
                const students = Array.isArray(data.students) ? data.students : [];

                if (students.length === 0) {
                    renderEmpty('No students found.', 'muted');
                    return;
                }

                studentTableBody.innerHTML = students.map(buildTableRow).join('');
                studentCards.innerHTML = students.map(buildStudentCard).join('');
            }

            function updateStudentPagination() {
                studentPageDisplay.textContent = String(currentStudentPage);
                studentPreviousButton.disabled = currentStudentPage <= 1;
                studentNextButton.disabled = currentStudentPage >= lastStudentPage;
                studentPagination.style.display = 'flex';
            }

            async function loadStudents(page = 1) {
                const searchValue = studentSearchInput.value.trim();

                if (studentController) {
                    studentController.abort();
                }

                studentController = new AbortController();

                const params = new URLSearchParams();
                params.set('page', String(page));
                if (searchValue !== '') {
                    params.set('search', searchValue);
                }

                const url = `${studentDataUrl}?${params.toString()}`;
                studentStatus.textContent = 'Loading students...';

                try {
                    const response = await fetch(url, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        signal: studentController.signal
                    });

                    if (!response.ok) {
                        throw new Error(`Server returned ${response.status}`);
                    }

                    const data = await response.json();
                    currentStudentPage = Number(data.current_page || 1);
                    lastStudentPage = Number(data.last_page || 1);

                    renderStudents(data);
                    updateStudentPagination();
                    studentStatus.textContent = '';
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Student loading failed:', error);
                    studentStatus.textContent = 'Unable to load students right now. Please try again.';
                    renderEmpty('Unable to load students.', 'error');
                }
            }

            studentNextButton.addEventListener('click', function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

            studentPreviousButton.addEventListener('click', function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

            studentSearchInput.addEventListener('input', function () {
                clearTimeout(studentSearchTimer);
                studentSearchTimer = setTimeout(function () {
                    loadStudents(1);
                }, 300);
            });

            document.addEventListener('DOMContentLoaded', function () {
                loadStudents(1);
            });
        })();
    </script>
@endsection
