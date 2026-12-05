<x-layouts.app title="Student Details">

    <div style="max-width:750px; margin:auto;">

        <h1>Student Details</h1>

        @if(session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        <div style="background:#f8fafc; padding:25px; border-radius:12px; border:1px solid #e2e8f0;">

            <h2>{{ $student->name }}</h2>

            <table>
                <tr>
                    <th>Student ID</th>
                    <td>{{ $student->id }}</td>
                </tr>

                <tr>
                    <th>Full Name</th>
                    <td>{{ $student->name }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $student->email }}</td>
                </tr>

                <tr>
                    <th>Phone</th>
                    <td>{{ $student->phone }}</td>
                </tr>

                <tr>
                    <th>Address</th>
                    <td>{{ $student->address ?: 'Not provided' }}</td>
                </tr>

                <tr>
                    <th>Date of Birth</th>
                    <td>{{ $student->date_of_birth ?: 'Not provided' }}</td>
                </tr>
            </table>

        </div>

        <div style="margin-top:25px;">
            <a href="{{ route('students.edit', $student) }}" class="button">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}">
                Back to Students
            </a>
        </div>

    </div>

</x-layouts.app>
