<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse, search and manage the courses offered by the institute.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="btn btn-primary w-full sm:w-auto">Create Course</a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off"
                   class="search-input">
        </div>

        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="table-th">ID</th>
                        <th class="table-th">Name</th>
                        <th class="table-th">Duration</th>
                        <th class="table-th">Fee</th>
                        <th class="table-th">Difficulty</th>
                        <th class="table-th">Active</th>
                        <th class="table-th">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results">
                    @forelse($courses as $course)
                        <tr class="table-row">
                            <td class="table-td">{{ $course->id }}</td>
                            <td class="table-td">{{ $course->name }}</td>
                            <td class="table-td">{{ $course->duration }} weeks</td>
                            <td class="table-td">{{ number_format($course->fee, 2) }}</td>
                            <td class="table-td">{{ $course->difficulty }}</td>
                            <td class="table-td">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="table-td">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('courses.show', $course) }}" class="table-link">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="table-link">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="table-td text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            const searchInput = document.querySelector('#course-search');
            const courseResults = document.querySelector('#course-results');
            const searchUrl = @json(route('courses.search'));
            const courseBaseUrl = @json(url('/courses'));

            let searchTimeout;           // debounce timer
            let searchController = null; // AbortController of the request in flight

            function messageRow(text) {
                return `<tr><td colspan="7" class="table-td text-center text-gray-500">${escapeHtml(text)}</td></tr>`;
            }

            function buildTableRow(course) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
                const fee = Number(course.fee).toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });

                return `
                    <tr class="table-row">
                        <td class="table-td">${escapeHtml(course.id)}</td>
                        <td class="table-td">${escapeHtml(course.name)}</td>
                        <td class="table-td">${escapeHtml(course.duration)} weeks</td>
                        <td class="table-td">${fee}</td>
                        <td class="table-td">${escapeHtml(course.difficulty)}</td>
                        <td class="table-td">${course.is_active ? 'Yes' : 'No'}</td>
                        <td class="table-td">
                            <div class="flex items-center gap-3">
                                <a href="${courseBaseUrl}/${encodeURIComponent(course.id)}" class="table-link">View</a>
                                <a href="${courseBaseUrl}/${encodeURIComponent(course.id)}/edit" class="table-link">Edit</a>
                                <form action="${courseBaseUrl}/${encodeURIComponent(course.id)}" method="POST" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            }

            async function searchCourses(search) {
                // Cancel the previous request so an old response can never overwrite newer results
                if (searchController) {
                    searchController.abort();
                }
                searchController = new AbortController();

                const params = new URLSearchParams({ search: search });

                try {
                    const response = await fetch(`${searchUrl}?${params}`, {
                        headers: { 'Accept': 'application/json' },
                        signal: searchController.signal,
                    });

                    // fetch only rejects on network failure; 404 and 500 must be checked by hand
                    if (!response.ok) {
                        throw new Error(`Server returned status ${response.status}`);
                    }

                    const data = await response.json();

                    courseResults.innerHTML = data.courses.length > 0
                        ? data.courses.map(buildTableRow).join('')
                        : messageRow('No courses found.');
                } catch (error) {
                    // A cancelled request is expected, not a real failure
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Course search failed:', error);
                    courseResults.innerHTML = messageRow('Could not load courses. Please check your connection and try again.');
                }
            }

            // Debounce: wait 300 ms after the last keystroke before sending a request
            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => searchCourses(this.value), 300);
            });
        </script>
    @endpush
</x-layouts.app>
