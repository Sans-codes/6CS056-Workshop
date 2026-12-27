<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Browse, search and manage the students enrolled at the institute.</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn btn-primary w-full sm:w-auto">Create Student</a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
            <input type="search" id="student-search" placeholder="Search students..." autocomplete="off"
                   class="search-input">
        </div>

        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="table-th">ID</th>
                        <th class="table-th">Name</th>
                        <th class="table-th">Email</th>
                        <th class="table-th">Phone</th>
                        <th class="table-th">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex items-center justify-between gap-3 border-t border-gray-200 p-4">
            <button type="button" id="student-previous" class="btn btn-secondary" disabled>Previous</button>
            <span id="student-page" class="text-sm text-gray-600">Page 1</span>
            <button type="button" id="student-next" class="btn btn-secondary">Next</button>
        </div>
    </div>

    @push('scripts')
        <script>
            const studentSearch = document.querySelector('#student-search');
            const studentTableBody = document.querySelector('#student-table-body');
            const studentsUrl = @json(route('students.data'));
            const studentBaseUrl = @json(url('/students'));

            // Pagination state
            let currentStudentPage = 1;
            let lastStudentPage = 1;
            let studentController = null; // AbortController of the request in flight
            let studentSearchTimeout;     // debounce timer

            function studentMessageRow(text) {
                return `<tr><td colspan="5" class="table-td text-center text-gray-500">${escapeHtml(text)}</td></tr>`;
            }

            // Returns the HTML for the table body (the PDF version returned undefined when empty)
            function renderStudents(data) {
                if (data.students.length === 0) {
                    return studentMessageRow('No students found.');
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

                return data.students.map(student => `
                    <tr class="table-row">
                        <td class="table-td">${escapeHtml(student.id)}</td>
                        <td class="table-td">${escapeHtml(student.name)}</td>
                        <td class="table-td">${escapeHtml(student.email)}</td>
                        <td class="table-td">${escapeHtml(student.phone || '-')}</td>
                        <td class="table-td">
                            <div class="flex items-center gap-3">
                                <a href="${studentBaseUrl}/${encodeURIComponent(student.id)}" class="table-link">View</a>
                                <a href="${studentBaseUrl}/${encodeURIComponent(student.id)}/edit" class="table-link">Edit</a>
                                <form action="${studentBaseUrl}/${encodeURIComponent(student.id)}" method="POST" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            // Parameters are named differently from the global state so they cannot shadow it
            function updateStudentPagination(current, last) {
                const lastPage = Math.max(1, last);

                document.querySelector('#student-previous').disabled = current <= 1;
                document.querySelector('#student-next').disabled = current >= lastPage;
                document.querySelector('#student-page').textContent = `Page ${current} of ${lastPage}`;
            }

            async function loadStudents(page = 1) {
                // Cancel the previous request so an old response can never overwrite newer data
                if (studentController) {
                    studentController.abort();
                }
                studentController = new AbortController();

                const params = new URLSearchParams({
                    search: studentSearch.value.trim(),
                    page: page,
                });

                try {
                    const response = await fetch(`${studentsUrl}?${params}`, {
                        headers: { 'Accept': 'application/json' },
                        signal: studentController.signal,
                    });

                    // fetch only rejects on network failure; 404 and 500 must be checked by hand
                    if (!response.ok) {
                        throw new Error(`Server returned status ${response.status}`);
                    }

                    const data = await response.json();

                    studentTableBody.innerHTML = renderStudents(data);

                    currentStudentPage = data.current_page;
                    lastStudentPage = data.last_page;
                    updateStudentPagination(currentStudentPage, lastStudentPage);
                } catch (error) {
                    // A cancelled request is expected, not a real failure
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Loading students failed:', error);
                    studentTableBody.innerHTML = studentMessageRow('Could not load students. Please check your connection and try again.');
                }
            }

            // Initial load: index() returned only this page, the students come from Fetch
            document.addEventListener('DOMContentLoaded', function () {
                loadStudents(1);
            });

            document.querySelector('#student-next').addEventListener('click', function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

            document.querySelector('#student-previous').addEventListener('click', function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

            // Debounced search: wait 300 ms after the last keystroke, always restart from page 1
            studentSearch.addEventListener('input', function () {
                clearTimeout(studentSearchTimeout);
                studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
            });
        </script>
    @endpush
</x-layouts.app>
