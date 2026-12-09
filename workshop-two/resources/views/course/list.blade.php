<x-layouts.app title="Courses">
    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    <section class="dashboard-list" data-record-list="{{ route('courses.search') }}" aria-label="Courses list">
        <div class="form-group">
            <label for="course-search">Search courses</label>
            <input type="search" maxlength="100" id="course-search" placeholder="Search by course name">
        </div>

        <p role="status" data-status></p>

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

            <tbody>
                @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }} weeks</td>
                        <td>{{ number_format($course->fee, 2) }}</td>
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

        <template data-row>
            <tr>
                <td data-field="id"></td>
                <td data-field="name"></td>
                <td data-field="duration"></td>
                <td data-field="fee"></td>
                <td data-field="difficulty"></td>
                <td data-field="is_active"></td>
                <td>
                    <a href="{{ route('courses.show', '__id__') }}">View</a>
                    <a href="{{ route('courses.edit', '__id__') }}">Edit</a>
                    <x-delete-form :action="route('courses.destroy', '__id__')" />
                </td>
            </tr>
        </template>
    </section>

    <script src="{{ asset('js/dashboard-list.js') }}" defer></script>
</x-layouts.app>
