 
# User Registration

```html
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

        <label>Email:</label>
        <input type="email" name="email" placeholder="Enter your email">
        <br><br>

        <label>Password:</label>
        <input type="password" name="password" placeholder="Enter your password">
        <br><br>

        <label>Confirm Password:</label>
        <input type="password" name="password_confirmation" placeholder="Confirm your password">
        <br><br>

        <button type="submit">Register</button>

    </form>

</body>
</html>
```
