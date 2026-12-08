
<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <input
        type="text"
        id="course-search"
        placeholder="Search Courses..."
    >

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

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

        <tbody id="course-table-body">

            @forelse($courses as $course)

                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ $course->fee }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}">
                            Edit
                        </a>

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                        />
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>

            @endforelse

        </tbody>
    </table>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>

        const searchInput = document.getElementById('course-search');
        const tableBody = document.getElementById('course-table-body');

        let searchTimeout = null;
        let controller = null;

        async function searchCourses() {

            // Abort previous request.
            if (controller) {
                controller.abort();
            }

            // Create a new controller.
            controller = new AbortController();

            // Get search input.
            const searchValue = searchInput.value;

            // Build query parameters.
            const params = new URLSearchParams({
                search: searchValue
            });

            try {

                // Fetch matching courses.
                const response = await fetch(
                    `{{ route('courses.search') }}?${params}`,
                    {
                        signal: controller.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                // Check response status.
                if (!response.ok) {
                    throw new Error('Request failed!');
                }

                // Convert response to JSON.
                const courses = await response.json();

                // Render courses.
                renderCourses(courses);

            } catch (error) {

                // Ignore aborted requests.
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Search error:', error);

                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Escape HTML to prevent HTML injection.
        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        // Display course data in the table.
        function renderCourses(courses) {

            if (courses.length === 0) {

                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7">No courses found.</td>
                    </tr>
                `;

                return;
            }

            let html = '';

            courses.forEach(course => {

                html += `
                    <tr>
                        <td>${escapeHTML(course.id)}</td>
                        <td>${escapeHTML(course.name)}</td>
                        <td>${escapeHTML(course.duration)} weeks</td>
                        <td>${escapeHTML(course.fee)}</td>
                        <td>${escapeHTML(course.difficulty)}</td>
                        <td>${course.is_active ? 'Yes' : 'No'}</td>

                        <td>
                            <a href="${escapeHTML(course.show_url)}">View</a>

                            <a href="${escapeHTML(course.edit_url)}">Edit</a>

                            <form action="${escapeHTML(course.delete_url)}"
                                  method="POST"
                                  style="display:inline">

                                <input
                                    type="hidden"
                                    name="_token"
                                    value="${escapeHTML(document.querySelector('meta[name=csrf-token]').content)}"
                                >

                                <input
                                    type="hidden"
                                    name="_method"
                                    value="DELETE"
                                >

                                <button type="submit">Delete</button>

                            </form>
                        </td>
                    </tr>
                `;
            });

            tableBody.innerHTML = html;
        }

        // Debouncing: wait 300ms after typing stops.
        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                searchCourses();
            }, 300);

        });

    </script>

</x-layouts.app>