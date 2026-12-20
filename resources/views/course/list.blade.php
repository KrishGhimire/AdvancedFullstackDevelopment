
<x-layouts.app title="Courses">
    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="button">
        Create Course
    </a>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    @if(session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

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
                    <td>{{ $course->fee }}</td>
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
</x-layouts.app>

@push('scripts')
<script>
    const searchInput = document.getElementById('course-search');
    const courseResults = document.getElementById('course-results');

    let debounceTimer;
    let searchController;

    // Build a course table row
    function buildTableRow(course) {
        const row = document.createElement('tr');

        const values = [
            course.id,
            course.name,
            course.duration + ' weeks',
            course.fee,
            course.difficulty,
            course.is_active ? 'Yes' : 'No'
        ];

        values.forEach(value => {
            const cell = document.createElement('td');
            cell.textContent = value;
            row.appendChild(cell);
        });

        const actions = document.createElement('td');

        const viewLink = document.createElement('a');
        viewLink.href = course.show_url;
        viewLink.textContent = 'View';

        const editLink = document.createElement('a');
        editLink.href = course.edit_url;
        editLink.textContent = 'Edit';

        actions.append(viewLink, document.createTextNode(' '), editLink);

        row.appendChild(actions);

        return row;
    }

    // Fetch matching courses
    async function searchCourses(search) {
        if (searchController) {
            searchController.abort();
        }

        searchController = new AbortController();

        const params = new URLSearchParams({
            search: search
        });

        try {
            const response = await fetch(
                `{{ route('courses.search') }}?${params.toString()}`,
                {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: searchController.signal
                }
            );

            if (!response.ok) {
                throw new Error('Failed to fetch courses.');
            }

            const courses = await response.json();

            courseResults.replaceChildren();

            if (courses.length === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');

                cell.colSpan = 7;
                cell.textContent = 'No courses found.';

                row.appendChild(cell);
                courseResults.appendChild(row);

                return;
            }

            courses.forEach(course => {
                courseResults.appendChild(buildTableRow(course));
            });

        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            courseResults.innerHTML =
                '<tr><td colspan="7">Something went wrong. Please try again.</td></tr>';
        }
    }

    // Debounce search input
    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(() => {
            searchCourses(searchInput.value.trim());
        }, 300);
    });
</script>
@endpush

