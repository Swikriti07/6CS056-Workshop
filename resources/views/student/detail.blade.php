
<x-layouts.app title="Student Details">

    <h1>Student Details</h1>

    {{-- Student Information --}}
    <div class="student-details">

        <p>
            <strong>ID:</strong>
            {{ $student->id }}
        </p>

        <p>
            <strong>Name:</strong>
            {{ $student->name }}
        </p>

        <p>
            <strong>Email:</strong>
            {{ $student->email }}
        </p>

        <p>
            <strong>Phone:</strong>
            {{ $student->phone }}
        </p>

        <p>
            <strong>Address:</strong>
            {{ $student->address ?? 'Not available' }}
        </p>

        <p>
            <strong>Date of Birth:</strong>
            {{ $student->date_of_birth
                ? \Illuminate\Support\Carbon::parse($student->date_of_birth)->format('d M Y')
                : 'Not available'
            }}
        </p>

        <p>
            <strong>Age:</strong>
            {{ $student->age ?? 'Not available' }}
        </p>

    </div>


    {{-- Student Actions --}}
    <div class="student-actions">

        <a
            href="{{ route('students.edit', $student) }}"
            class="btn"
        >
            Edit Student
        </a>

        <a
            href="{{ route('students.index') }}"
            class="btn"
        >
            Back to Students
        </a>

    </div>

</x-layouts.app>
