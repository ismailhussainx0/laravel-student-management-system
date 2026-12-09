<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

    <h2>Add New Student</h2>

    <form action="/students" method="POST">
        @csrf

        <label>Name:</label>
        <input type="text" name="name">

        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Email:</label>
        <input type="email" name="email">

        @error('email')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone">

        @error('phone')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Course:</label>
        <input type="text" name="course">

          @error('course')
            <p>{{ $message }}</p>
        @enderror


        <br><br>

        <label>Batch:</label>
        <input type="text" name="batch">

          @error('batch')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Add Student</button>
    </form>

</body>
</html>




</body>
</html>