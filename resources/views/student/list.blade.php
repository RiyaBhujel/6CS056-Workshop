
<x-layouts.app title="Students">

    <h1>Students</h1>

    <!-- Search students -->
    <input
        type="text"
        id="student-search"
        placeholder="Search students by name..."
    >

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <!-- Student table -->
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
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <!-- Pagination -->
    <div style="margin-top: 20px;">
        <button type="button" id="previous-page" disabled>
            Previous
        </button>

        <span id="page-info">Page 1 of 1</span>

        <button type="button" id="next-page" disabled>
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
                        <td colspan="5">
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
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
                return;
            }

            let html = '';

            students.forEach(student => {

                html += `
                    <tr>
                        <td>${escapeHTML(student.id)}</td>
                        <td>${escapeHTML(student.name)}</td>
                        <td>${escapeHTML(student.email)}</td>
                        <td>${escapeHTML(student.phone)}</td>

                        <td>
                            <a href="${escapeHTML(student.show_url)}">View</a>

                            <a href="${escapeHTML(student.edit_url)}">Edit</a>

                            <form action="${escapeHTML(student.delete_url)}"
                                  method="POST"
                                  style="display:inline">

                                <input type="hidden"
                                       name="_token"
                                       value="${escapeHTML(document.querySelector('meta[name=csrf-token]').content)}">

                                <input type="hidden"
                                       name="_method"
                                       value="DELETE">

                                <button type="submit">Delete</button>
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