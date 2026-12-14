<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>


    <h2>Edit Student</h2>

    <form action="/students/{{ $student->id }}/update" method="post">

        @csrf
        @method('PUT')


        <label>Name:</label>
        <input type="text" name="name" value="{{ $student->name }}">

        @error('name')
            {{$message}}
        @enderror


        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ $student->email }}">

          @error('email')
            {{$message}}
        @enderror

        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="{{ $student->phone }}">

          @error('phone')
            {{$message}}
        @enderror

        <br><br>

        <label>Course:</label>
        <input type="text" name="course" value="{{ $student->course }}">

        @error('course')
            {{$message}}
        @enderror

        <br><br>

        <label>Batch:</label>
        <input type="text" name="batch" value="{{ $student->batch }}">

        @error('batch')
            {{$message}}
        @enderror        

        <br><br>

        <button type="submit">Update Student</button>

    </form>

</body>
</html>
