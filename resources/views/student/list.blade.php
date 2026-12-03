
<x-layouts.app title="Students">

    <h1>Students</h1>

    {{-- Add Student Button --}}
    <a href="{{ route('students.create') }}" class="btn">
        Add Student
    </a>


    {{-- Student Search --}}
    <div class="form-group">

        <label for="student-search">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
        >

    </div>


    {{-- Student Table --}}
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

            <tr>
                <td colspan="5">Loading students...</td>
            </tr>

        </tbody>

    </table>


    {{-- Pagination --}}
    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

    </div>


    {{-- Student JavaScript --}}
    <script>

        // Get HTML elements

        const searchInput = document.querySelector('#student-search');

        const studentTableBody = document.querySelector('#student-table-body');

        const previousButton = document.querySelector('#student-previous');

        const nextButton = document.querySelector('#student-next');

        const pageLabel = document.querySelector('#student-page');


        // Global variables

        let currentStudentPage = 1;

        let lastStudentPage = 1;

        let studentController = null;

        let searchTimeout = null;


        // Laravel route URLs

        const dataUrl = @json(route('students.data'));

        const showUrlTemplate = @json(
            route('students.show', ['student' => '__STUDENT_ID__'])
        );

        const editUrlTemplate = @json(
            route('students.edit', ['student' => '__STUDENT_ID__'])
        );

        const deleteUrlTemplate = @json(
            route('students.destroy', ['student' => '__STUDENT_ID__'])
        );

        const csrfToken = @json(csrf_token());


        // Escape HTML values

        function escapeHTML(value) {

            return String(value ?? '').replace(/[&<>"']/g, function(char) {

                const entities = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };

                return entities[char];

            });

        }


        // Render students

        function renderStudents(data) {

            let studentTableRows = '';

            // Check whether students exist

            if (data.students.length === 0) {

                studentTableRows = `
                    <tr>
                        <td colspan="5">
                            No students found.
                        </td>
                    </tr>
                `;

                studentTableBody.innerHTML = studentTableRows;

                return;

            }


            // Generate student table rows

            data.students.forEach(student => {

                const id = encodeURIComponent(student.id);

                const showUrl = showUrlTemplate.replace(
                    '__STUDENT_ID__',
                    id
                );

                const editUrl = editUrlTemplate.replace(
                    '__STUDENT_ID__',
                    id
                );

                const deleteUrl = deleteUrlTemplate.replace(
                    '__STUDENT_ID__',
                    id
                );


                studentTableRows += `

                    <tr>

                        <td>${escapeHTML(student.id)}</td>

                        <td>${escapeHTML(student.name)}</td>

                        <td>${escapeHTML(student.email)}</td>

                        <td>${escapeHTML(student.phone)}</td>

                        <td>

                            <a href="${showUrl}">
                                View
                            </a>

                            <a href="${editUrl}">
                                Edit
                            </a>

                            <form
                                action="${deleteUrl}"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this student?')"
                            >

                                <input
                                    type="hidden"
                                    name="_token"
                                    value="${escapeHTML(csrfToken)}"
                                >

                                <input
                                    type="hidden"
                                    name="_method"
                                    value="DELETE"
                                >

                                <button type="submit" class="btn">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                `;

            });


            // Display students

            studentTableBody.innerHTML = studentTableRows;

        }


        // Update pagination controls

        function updateStudentPagination(currentPage, lastPage) {

            // Disable Previous on first page

            previousButton.disabled = currentPage === 1;


            // Disable Next on last page

            nextButton.disabled = currentPage === lastPage;


            // Display current page

            pageLabel.textContent =
                `Page ${currentPage} of ${lastPage}`;

        }


        // Load students using Fetch API

        async function loadStudents(page = 1) {


            // Abort previous request

            if (studentController) {

                studentController.abort();

            }


            // Create new AbortController

            const controller = new AbortController();

            studentController = controller;


            // Get search value

            const search = searchInput.value;


            // Build URL parameters

            const params = new URLSearchParams({

                search: search,

                page: page

            });


            try {

                // Send Fetch request

                const response = await fetch(
                    `${dataUrl}?${params.toString()}`,
                    {

                        method: 'GET',

                        headers: {

                            'Accept': 'application/json',

                            'X-Requested-With': 'XMLHttpRequest'

                        },

                        signal: controller.signal

                    }
                );


                // Check response status

                if (!response.ok) {

                    throw new Error('Unable to load students');

                }


                // Convert response into JSON

                const data = await response.json();


                // Update pagination variables

                currentStudentPage = data.current_page;

                lastStudentPage = data.last_page;


                // Render students

                renderStudents(data);


                // Update pagination

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );


            } catch (error) {


                // Ignore aborted requests

                if (error.name === 'AbortError') {

                    return;

                }


                // Display errors

                console.error('Student loading error:', error);

                studentTableBody.innerHTML = `

                    <tr>
                        <td colspan="5">
                            Unable to load students. Please try again.
                        </td>
                    </tr>

                `;

            } finally {

                if (studentController === controller) {

                    studentController = null;

                }

            }

        }


        // Next button

        nextButton.addEventListener('click', function() {

            if (currentStudentPage < lastStudentPage) {

                loadStudents(currentStudentPage + 1);

            }

        });


        // Previous button

        previousButton.addEventListener('click', function() {

            if (currentStudentPage > 1) {

                loadStudents(currentStudentPage - 1);

            }

        });


        // Debounced student search

        searchInput.addEventListener('input', function() {

            // Clear previous timeout

            clearTimeout(searchTimeout);


            // Wait 500 milliseconds

            searchTimeout = setTimeout(function() {

                // Search always starts from page 1

                loadStudents(1);

            }, 500);

        });


        // Load students when page opens

        document.addEventListener('DOMContentLoaded', function() {

            loadStudents(1);

        });

    </script>

</x-layouts.app>
