<h1>Students</h1>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Phone</th>
            <th>Address</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($students as $student)
            <tr>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->course?->name ?? 'No course' }}</td>
                <td>{{ $student->profile?->phone ?? 'No profile' }}</td>
                <td>{{ $student->profile?->address ?? 'No address' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No students found.</td>
            </tr>
        @endforelse
    </tbody>
</table>