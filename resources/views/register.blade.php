<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
</head>
<body>

    <h2>Create Account</h2>

    <form action="/register" method="POST">

        @csrf

        <label>Name:</label>
        <input type="text" name="name" placeholder="Enter your name">
        <br><br>

        @error('name')
            {{$message}}
            <br><br>
        @enderror

        <label>Email:</label>
        <input type="email" name="email" placeholder="Enter your email">
        <br><br>

         @error('email')
            {{$message}}
            <br>
            <br>
        @enderror

        <label>Password:</label>
        <input type="password" name="password" placeholder="Enter your password">
        <br><br>

         @error('password')
            {{$message}}
            <br>
            <br>
        @enderror

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" placeholder="Confirm your password">
        <br><br>

         @error('confirm_password')
            {{$message}}
            <br>
        @enderror

        <button type="submit">Register</button>

    </form>

</body>
</html>
