
<x-layouts.app title="Courses">

    <h1>Courses</h1>

    {{-- Create Course Button --}}
    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    {{-- Course Search --}}
    <div class="form-group">

        <label for="course-search">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >

    </div>


    {{-- Course Table --}}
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

                    <td>
                        {{ number_format($course->fee, 2) }}
                    </td>

                    <td>{{ $course->difficulty }}</td>

                    <td>
                        {{ $course->is_active ? 'Yes' : 'No' }}
                    </td>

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
                    <td colspan="7">
                        No courses found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


    {{-- Course Search JavaScript --}}
    <script>

        // Get HTML elements
        const searchInput = document.querySelector('#course-search');

        const courseResults = document.querySelector('#course-results');


        // Global variables
        let searchTimeout = null;

        let courseController = null;


        // Laravel-generated route URLs
        const searchUrl = @json(route('courses.search'));

        const showUrlTemplate = @json(
            route('courses.show', ['course' => '__COURSE_ID__'])
        );

        const editUrlTemplate = @json(
            route('courses.edit', ['course' => '__COURSE_ID__'])
        );

        const deleteUrlTemplate = @json(
            route('courses.destroy', ['course' => '__COURSE_ID__'])
        );

        const csrfToken = @json(csrf_token());


        // Escape HTML values
        function escapeHTML(value) {

            return String(value ?? '').replace(/[&<>"']/g, function (char) {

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


        // Build course table row
        function buildTableRow(course) {

            const id = encodeURIComponent(course.id);

            const name = escapeHTML(course.name);

            const duration = escapeHTML(course.duration);

            const difficulty = escapeHTML(course.difficulty);

            const fee = Number(course.fee);

            const formattedFee = Number.isFinite(fee)
                ? fee.toFixed(2)
                : '0.00';

            const active = course.is_active
                ? 'Yes'
                : 'No';

            const showUrl = showUrlTemplate.replace(
                '__COURSE_ID__',
                id
            );

            const editUrl = editUrlTemplate.replace(
                '__COURSE_ID__',
                id
            );

            const deleteUrl = deleteUrlTemplate.replace(
                '__COURSE_ID__',
                id
            );

            return `

                <tr>

                    <td>${escapeHTML(course.id)}</td>

                    <td>${name}</td>

                    <td>${duration} weeks</td>

                    <td>${formattedFee}</td>

                    <td>${difficulty}</td>

                    <td>${active}</td>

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
                            onsubmit="return confirm('Are you sure you want to delete this record?')"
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

        }


        // Search courses using Fetch API
        async function searchCourses(search) {

            // Abort previous request
            if (courseController) {

                courseController.abort();

            }

            // Create new AbortController
            const controller = new AbortController();

            courseController = controller;


            // Build URL parameters
            const params = new URLSearchParams({

                search: search

            });


            try {

                // Send Fetch request
                const response = await fetch(
                    `${searchUrl}?${params.toString()}`,
                    {
                        method: 'GET',

                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },

                        signal: controller.signal
                    }
                );


                // Check response
                if (!response.ok) {

                    throw new Error('Unable to load courses');

                }


                // Convert response to JSON
                const courses = await response.json();


                // Clear previous results
                courseResults.innerHTML = '';


                // Check whether courses exist
                if (courses.length === 0) {

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">
                                No courses found.
                            </td>
                        </tr>
                    `;

                    return;

                }


                // Display courses
                courses.forEach(course => {

                    courseResults.insertAdjacentHTML(
                        'beforeend',
                        buildTableRow(course)
                    );

                });


            } catch (error) {

                // Ignore aborted requests
                if (error.name === 'AbortError') {

                    return;

                }

                console.error('Course search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;

            } finally {

                if (courseController === controller) {

                    courseController = null;

                }

            }

        }


        // Debouncing
        searchInput.addEventListener('input', function () {

            // Clear previous timeout
            clearTimeout(searchTimeout);

            // Wait 500 milliseconds
            searchTimeout = setTimeout(() => {

                searchCourses(searchInput.value);

            }, 500);

        });

    </script>

</x-layouts.app>
