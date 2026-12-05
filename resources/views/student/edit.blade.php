<x-layouts.app title="Edit Student">

    <div style="max-width:650px; margin:auto;">

        <h1>Edit Student</h1>
        <p>Update the information for {{ $student->name }}.</p>

        <form action="{{ route('students.update', $student) }}" method="POST"
              style="margin-top:25px;">
            @csrf
            @method('PUT')

            @include('student._form')

            <button type="submit">Update Student</button>

            <a href="{{ route('students.show', $student) }}"
               style="margin-left:12px;">
                Cancel
            </a>
        </form>

    </div>

</x-layouts.app>
