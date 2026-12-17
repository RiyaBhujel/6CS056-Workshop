
<x-layouts.app title="Students">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <h1 class="text-2xl font-bold text-gray-800">
            Students
        </h1>

        <a href="{{ route('students.create') }}"
           class="inline-block rounded-md bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700">
            Create Student
        </a>

    </div>

    <!-- Search students -->
    <div class="mb-6">
        <input
            type="text"
            id="student-search"
            placeholder="Search students by name..."
            class="w-full rounded-md border border-gray-300 bg-white px-4 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
        >
    </div>

    <!-- Student table -->
    <div class="overflow-x-auto rounded-lg bg-white shadow-md">

        <table class="w-full text-left text-sm text-gray-700">

            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body" class="divide-y divide-gray-200">

                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        Loading students...
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-wrap items-center justify-center gap-4">

        <button
            type="button"
            id="previous-page"
            disabled
            class="rounded-md bg-gray-200 px-4 py-2 text-gray-700 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50"
        >
            Previous
        </button>

        <span id="page-info" class="text-sm font-medium text-gray-700">
            Page 1 of 1
        </span>

        <button
            type="button"
            id="next-page"
            disabled
            class="rounded-md bg-gray-200 px-4 py-2 text-gray-700 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50"
        >
            Next
        </button>

    </div>

    <!-- CSRF token for delete forms -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        const searchInput = document.getElementById('student-search');
        const tableBody = document.getElementById('student-table-body');

        const previousButton = document.getElementById('previous-page');
        const nextButton = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');

        let currentPage = 1;
        let lastPage = 1;

        let searchTimeout = null;
        let controller = null;

        // Fetch student data from Laravel.
        async function loadStudents() {

            // Cancel the previous request if it is still running.
            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            const params = new URLSearchParams({
                search: searchInput.value,
                page: currentPage
            });

            try {
                const response = await fetch(
                    `{{ route('students.data') }}?${params}`,
                    {
                        signal: controller.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                currentPage = data.current_page;
                lastPage = data.last_page;

                renderStudents(data.students);
                updatePagination();

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-red-600">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Prevent HTML injection when displaying student data.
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

        // Display students inside the table.
        function renderStudents(students) {

            if (students.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;
                return;
            }

            let html = '';

            students.forEach(student => {

                html += `
                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-3">${escapeHTML(student.id)}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">${escapeHTML(student.name)}</td>
                        <td class="px-4 py-3">${escapeHTML(student.email)}</td>
                        <td class="px-4 py-3">${escapeHTML(student.phone)}</td>

                        <td class="px-4 py-3 whitespace-nowrap">

                            <a href="${escapeHTML(student.show_url)}"
                               class="mr-2 text-blue-600 hover:underline">
                                View
                            </a>

                            <a href="${escapeHTML(student.edit_url)}"
                               class="mr-2 text-yellow-600 hover:underline">
                                Edit
                            </a>

                            <form action="${escapeHTML(student.delete_url)}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this student?')">

                                <input type="hidden"
                                       name="_token"
                                       value="${escapeHTML(document.querySelector('meta[name=csrf-token]').content)}">

                                <input type="hidden"
                                       name="_method"
                                       value="DELETE">

                                <button
                                    type="submit"
                                    class="rounded-md bg-red-600 px-3 py-1 text-white hover:bg-red-700"
                                >
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>
                `;
            });

            tableBody.innerHTML = html;
        }

        // Update pagination buttons and page information.
        function updatePagination() {

            pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;
        }

        // Search students after a 300ms delay.
        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {

                currentPage = 1;
                loadStudents();

            }, 300);
        });

        // Load the previous page.
        previousButton.addEventListener('click', function () {

            if (currentPage > 1) {
                currentPage--;
                loadStudents();
            }
        });

        // Load the next page.
        nextButton.addEventListener('click', function () {

            if (currentPage < lastPage) {
                currentPage++;
                loadStudents();
            }
        });

        // Load the first page when the page opens.
        loadStudents();
    </script>

</x-layouts.app>
