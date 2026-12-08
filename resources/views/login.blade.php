
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
</head>
<body>

    <h2>Login to Your Account</h2>

    <form action="/login" method="POST">
        @csrf

        <label>Email:</label>
        <input
            type="email"
            name="email"
            placeholder="Enter your email"
        >

        @error('login')
            {{$message}}
        @enderror

        @error('email')
            {{$message}}
        @enderror
        <br><br>

        <label>Password:</label>
        <input
            type="password"
            name="password"
            placeholder="Enter your password"
        >
        <br><br>

        @error('login')
            {{$message}}
        @enderror

         @error('password')
            {{$message}}
        @enderror

        <button type="submit">Login</button>
    </form>

</body>
</html>
