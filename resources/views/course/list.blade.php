
<x-layouts.app title="Courses">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <h1 class="text-2xl font-bold text-gray-800">
            Courses
        </h1>

        <a href="{{ route('courses.create') }}"
           class="inline-block rounded-md bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700">
            Create Course
        </a>

    </div>

    <div class="mb-6">
        <input
            type="text"
            id="course-search"
            placeholder="Search Courses..."
            class="w-full rounded-md border border-gray-300 bg-white px-4 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
        >
    </div>

    <div class="overflow-x-auto rounded-lg bg-white shadow-md">

        <table class="w-full text-left text-sm text-gray-700">

            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Duration</th>
                    <th class="px-4 py-3">Fee</th>
                    <th class="px-4 py-3">Difficulty</th>
                    <th class="px-4 py-3">Active</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="course-table-body" class="divide-y divide-gray-200">

                @forelse($courses as $course)

                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-3">{{ $course->id }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                        <td class="px-4 py-3">{{ $course->duration }} weeks</td>
                        <td class="px-4 py-3">{{ $course->fee }}</td>
                        <td class="px-4 py-3">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3">
                            {{ $course->is_active ? 'Yes' : 'No' }}
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('courses.show', $course) }}"
                               class="mr-2 text-blue-600 hover:underline">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="mr-2 text-yellow-600 hover:underline">
                                Edit
                            </a>

                            <x-delete-form
                                :action="route('courses.destroy', $course)"
                            />
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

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
                        <td colspan="7" class="px-4 py-6 text-center text-red-600">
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
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                `;

                return;
            }

            let html = '';

            courses.forEach(course => {

                html += `
                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-3">${escapeHTML(course.id)}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">${escapeHTML(course.name)}</td>
                        <td class="px-4 py-3">${escapeHTML(course.duration)} weeks</td>
                        <td class="px-4 py-3">${escapeHTML(course.fee)}</td>
                        <td class="px-4 py-3">${escapeHTML(course.difficulty)}</td>
                        <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>

                        <td class="px-4 py-3 whitespace-nowrap">

                            <a href="${escapeHTML(course.show_url)}"
                               class="mr-2 text-blue-600 hover:underline">
                                View
                            </a>

                            <a href="${escapeHTML(course.edit_url)}"
                               class="mr-2 text-yellow-600 hover:underline">
                                Edit
                            </a>

                            <form action="${escapeHTML(course.delete_url)}"
                                  method="POST"
                                  class="inline">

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

                                <button type="submit"
                                        class="rounded-md bg-red-600 px-3 py-1 text-white hover:bg-red-700">
                                    Delete
                                </button>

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
