<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div class="form-group" style="margin-top: 16px;">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off"
               style="width: 100%; max-width: 400px; padding: 6px;">
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @push('scripts')
        <script>
            const searchInput = document.querySelector('#course-search');
            const courseResults = document.querySelector('#course-results');
            const searchUrl = @json(route('courses.search', [], false));

            let searchTimeout;           // debounce timer
            let searchController = null; // AbortController of the request in flight

            function messageRow(text) {
                return `<tr><td colspan="7">${escapeHtml(text)}</td></tr>`;
            }

            function buildTableRow(course) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
                const fee = Number(course.fee).toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });

                return `
                    <tr>
                        <td>${escapeHtml(course.id)}</td>
                        <td>${escapeHtml(course.name)}</td>
                        <td>${escapeHtml(course.duration)} weeks</td>
                        <td>${fee}</td>
                        <td>${escapeHtml(course.difficulty)}</td>
                        <td>${course.is_active ? 'Yes' : 'No'}</td>
                        <td>
                            <a href="/courses/${encodeURIComponent(course.id)}">View</a>
                            <a href="/courses/${encodeURIComponent(course.id)}/edit">Edit</a>
                            <form action="/courses/${encodeURIComponent(course.id)}" method="POST" class="inline-form"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn">Delete</button>
                            </form>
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