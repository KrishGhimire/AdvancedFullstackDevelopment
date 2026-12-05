<x-layouts.app title="Create Student">

    <div style="max-width:650px; margin:auto;">

        <h1>Add New Student</h1>
        <p>Enter the student's information below.</p>

        <form action="{{ route('students.store') }}" method="POST"
              style="margin-top:25px;">
            @csrf

            @include('student._form', ['student' => new \App\Models\Student()])

            <button type="submit">Create Student</button>

            <a href="{{ route('students.index') }}" style="margin-left:12px;">
                Cancel
            </a>
        </form>

    </div>

</x-layouts.app>
