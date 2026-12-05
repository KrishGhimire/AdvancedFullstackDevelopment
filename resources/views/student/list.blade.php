<x-layouts.app title="Students">

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px;">
        <div>
            <h1>Student Management</h1>
            <p>View and manage all registered students.</p>
        </div>

        <a href="{{ route('students.create') }}" class="button">
            + Add New Student
        </a>
    </div>

    @if(session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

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

        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td><strong>{{ $student->name }}</strong></td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>
                        <a href="{{ route('students.show', $student) }}">View</a>
                        <a href="{{ route('students.edit', $student) }}">Edit</a>

                        <form
                            action="{{ route('students.destroy', $student) }}"
                            method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('Are you sure you want to delete this student?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:#dc2626;">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding:30px;">
                        No students found. Add your first student!
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</x-layouts.app>
