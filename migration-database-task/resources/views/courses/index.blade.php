<h1>Courses</h1>

@forelse ($courses as $course)
    <h2>{{ $course->name }}</h2>
    <p>{{ $course->description }}</p>

    <ul>
        @forelse ($course->students as $student)
            <li>{{ $student->name }}</li>
        @empty
            <li>No students enrolled.</li>
        @endforelse
    </ul>
@empty
    <p>No courses found.</p>
@endforelse