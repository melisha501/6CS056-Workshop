@extends('layouts.app')

@section('title', 'Student Management System')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Student Management System</h1>
            <p class="mt-1 text-sm text-slate-500">View, manage and maintain all registered students.</p>
        </div>

        <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
            <span aria-hidden="true">+</span> Add New Student
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-4">
            <label for="student-search" class="mb-2 block text-sm font-semibold text-slate-700">Search students</label>
            <input
                type="text"
                id="student-search"
                placeholder="Search by name, email, or phone..."
                autocomplete="off"
                class="w-full max-w-sm rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/25"
            >
            <p id="student-search-status" class="mt-2 min-h-5 text-sm text-slate-500" aria-live="polite"></p>
        </div>

        <div class="overflow-x-auto rounded-lg border border-slate-200">
            <table class="w-full min-w-[820px] border-collapse text-left text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">ID</th>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Name</th>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Email</th>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Phone</th>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Address</th>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Date of Birth</th>
                        <th scope="col" class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body"></tbody>
            </table>
        </div>

        <div id="student-pagination" class="mt-5 flex flex-col gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:items-center sm:justify-end">
            <button type="button" id="student-previous" class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400/40 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
            <span class="text-sm text-slate-600">Page <strong id="student-page" class="font-semibold text-slate-900">1</strong></span>
            <button type="button" id="student-next" class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400/40 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
        </div>
    </div>

    <script>
        (function () {
            let currentStudentPage = 1;
            let lastStudentPage = 1;
            let studentController = null;
            let studentSearchTimer = null;

            const studentTableBody = document.getElementById('student-table-body');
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

            function renderStudents(data) {
                const students = Array.isArray(data.students) ? data.students : [];

                if (students.length === 0) {
                    studentTableBody.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">No students found.</td>
                        </tr>
                    `;
                    return;
                }

                studentTableBody.innerHTML = students.map(function (student) {
                    const showUrl = @json(url('/students')) + '/' + encodeURIComponent(student.id);
                    const editUrl = showUrl + '/edit';
                    const address = student.address ? escapeHtml(student.address) : 'N/A';
                    const dateOfBirth = formatDate(student.date_of_birth);

                    return `
                        <tr class="transition hover:bg-slate-50">
                            <td class="border-b border-slate-200 px-4 py-3">
                                <span class="inline-flex min-w-9 items-center justify-center rounded-full bg-blue-50 px-2 py-1 text-xs font-bold text-blue-700">${escapeHtml(student.id)}</span>
                            </td>
                            <td class="whitespace-nowrap border-b border-slate-200 px-4 py-3 font-semibold text-slate-900">${escapeHtml(student.name)}</td>
                            <td class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-slate-600">${escapeHtml(student.email)}</td>
                            <td class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-slate-600">${escapeHtml(student.phone)}</td>
                            <td class="border-b border-slate-200 px-4 py-3 text-slate-600">${address}</td>
                            <td class="whitespace-nowrap border-b border-slate-200 px-4 py-3 text-slate-600">${escapeHtml(dateOfBirth)}</td>
                            <td class="border-b border-slate-200 px-4 py-3">
                                <div class="flex flex-wrap items-center gap-2 whitespace-nowrap">
                                    <a href="${showUrl}" class="inline-flex items-center justify-center rounded-md bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500/30">View</a>
                                    <a href="${editUrl}" class="inline-flex items-center justify-center rounded-md bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">Edit</a>
                                    <form action="${showUrl}" method="POST" onsubmit="return confirm('Delete this student? This action cannot be undone.');">
                                        <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500/30">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');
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
                    studentTableBody.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-red-600">Unable to load students.</td>
                        </tr>
                    `;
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
