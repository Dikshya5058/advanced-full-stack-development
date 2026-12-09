<x-layouts.app title="Students">
    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <section class="dashboard-list" data-record-list="{{ route('students.data') }}" aria-label="Students list">
        <div class="form-group">
            <label for="student-search">Search students</label>
            <input type="search" maxlength="100" id="student-search" placeholder="Search by name, email or phone">
        </div>

        <p role="status" data-status></p>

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

            <tbody></tbody>
        </table>

        <nav data-pagination aria-label="Student pagination">
            <button type="button" data-previous disabled>Previous</button>
            <span data-page>Page 1</span>
            <button type="button" data-next disabled>Next</button>
        </nav>

        <template data-row>
            <tr>
                <td data-field="id"></td>
                <td data-field="name"></td>
                <td data-field="email"></td>
                <td data-field="phone"></td>
                <td>
                    <a href="{{ route('students.show', '__id__') }}">View</a>
                    <a href="{{ route('students.edit', '__id__') }}">Edit</a>
                    <x-delete-form :action="route('students.destroy', '__id__')" />
                </td>
            </tr>
        </template>
    </section>

    <script src="{{ asset('js/dashboard-list.js') }}" defer></script>
</x-layouts.app>
