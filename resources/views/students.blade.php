<!DOCTYPE html>
<html>
<head>
    <title>All Students</title>
</head>
<body>

    <h2>All Students</h2>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Batch</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        @forelse($students as $student)

            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>{{ $student->course }}</td>
                <td>{{ $student->batch }}</td>

                <!-- Edit Button -->
                 <td>
                    <a href="/students/{{$student->id}}/edit">Edit</a>
                </td>
            </tr>

        @empty

            <tr>
                <td colspan="6">No Students Found</td>
            </tr>

        @endforelse

        </tbody>
    </table>

</body>
</html>