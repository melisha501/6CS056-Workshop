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
        <div style="margin-bottom: 16px;">
            <label for="student-search" style="display:block; font-size:0.88rem; font-weight:700; color:#334155; margin-bottom:6px;">Search students</label>
            <input
                type="text"
                id="student-search"
                placeholder="Search by name, email, or phone..."
                autocomplete="off"
                style="width:100%; max-width:360px; padding:11px 13px; border:1px solid #cbd5e1; border-radius:9px; font:inherit; font-size:0.95rem;"
            >
            <p id="student-search-status" class="muted" style="margin-top:8px; min-height:1.2em;" aria-live="polite"></p>
        </div>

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

                <tbody id="student-table-body"></tbody>
            </table>
        </div>

        <div id="student-pagination" style="display:flex; align-items:center; justify-content:flex-end; gap:10px; margin-top:18px; padding-top:18px; border-top:1px solid #e2e8f0;">
            <button type="button" id="student-previous" class="btn btn-secondary btn-sm">Previous</button>
            <span style="font-size:0.92rem; color:#475569;">Page <strong id="student-page">1</strong></span>
            <button type="button" id="student-next" class="btn btn-secondary btn-sm">Next</button>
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
                            <td colspan="7" style="text-align:center; padding: 28px; color:#64748b;">No students found.</td>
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
                        <tr>
                            <td><span class="id-badge">${escapeHtml(student.id)}</span></td>
                            <td><strong>${escapeHtml(student.name)}</strong></td>
                            <td>${escapeHtml(student.email)}</td>
                            <td>${escapeHtml(student.phone)}</td>
                            <td>${address}</td>
                            <td>${escapeHtml(dateOfBirth)}</td>
                            <td>
                                <div class="actions">
                                    <a href="${showUrl}" class="btn btn-link btn-link-view">View</a>
                                    <a href="${editUrl}" class="btn btn-link btn-link-edit">Edit</a>
                                    <form action="${showUrl}" method="POST" onsubmit="return confirm('Delete this student? This action cannot be undone.');">
                                        <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-link btn-link-delete">Delete</button>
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
                            <td colspan="7" style="text-align:center; padding: 28px; color:#b91c1c;">Unable to load students.</td>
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
