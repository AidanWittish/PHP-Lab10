<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <div style="border: 3px solid #222; border-radius: 5px;">
        <h2>Registration</h2>
        <form action="/register" method="post">
            @csrf
            <input type="text" name="name" id="" placeholder="Name">
            <br>
            <input type="email" name="email" id="" placeholder="Email Address">
            <br>
            <input type="password" name="password" id="" placeholder="Password">
            <br>
            <button>Submit</button>
        </form>
    </div>
</body>
</html>