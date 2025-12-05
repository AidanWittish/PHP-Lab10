<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab-10</title>
</head>
<body>
    <div style="border: 3px solid #222; border-radius: 5px;">
        <h2>Login</h2>
        <form action="/page1" method="post">
            @csrf
            <input type="text" name="loginName" id="" placeholder="Name">
            <br>
            <input type="password" name="loginPassword" id="" placeholder="Password">
            <br>
            <button>Login</button>
        </form>
        <p>Want to be a member and create an account? <a href="/register">Sign Up</a> Here</p>
    </div>
</body>
</html>