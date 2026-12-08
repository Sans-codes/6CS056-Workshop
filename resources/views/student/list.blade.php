<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group" style="margin-top: 16px;">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..." autocomplete="off"
               style="width: 100%; max-width: 400px; padding: 6px;">
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination" class="pagination">
        <button type="button" id="student-previous" class="btn" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn">Next</button>
    </div>

    @push('scripts')
        <script>
            const studentSearch = document.querySelector('#student-search');
            const studentTableBody = document.querySelector('#student-table-body');
            const studentsUrl = @json(route('students.data', [], false));

            // Pagination state
            let currentStudentPage = 1;
            let lastStudentPage = 1;
            let studentController = null; // AbortController of the request in flight
            let studentSearchTimeout;     // debounce timer

            function studentMessageRow(text) {
                return `<tr><td colspan="5">${escapeHtml(text)}</td></tr>`;
            }

            // Returns the HTML for the table body (the PDF version returned undefined when empty)
            function renderStudents(data) {
                if (data.students.length === 0) {
                    return studentMessageRow('No students found.');
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

                return data.students.map(student => `
                    <tr>
                        <td>${escapeHtml(student.id)}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone || '-')}</td>
                        <td>
                            <a href="/students/${encodeURIComponent(student.id)}">View</a>
                            <a href="/students/${encodeURIComponent(student.id)}/edit">Edit</a>
                            <form action="/students/${encodeURIComponent(student.id)}" method="POST" class="inline-form"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn">Delete</button>
                            </form>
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