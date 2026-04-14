<!doctype html>

<html>
<head>
    <meta charset = "utf-8">
    <title>Login Page</title>
    <link rel="shortcut icon" type="image/svg" href="favicon.svg"/> 
</head>
<body>
    <div>
        <h2>Login</h2>
        <form action = "loginController.php" method = "post">
                <label>Email Address</label> <br>
                <input type = "text" name = "email"><br>
                <label>Password</label> <br>
                <input type = "password" name = "password"><br>
                <input type = "submit" value = "Log In">
        </form>
        <form action = "resetController.php" method = "post">
                <label>Email Address</label> <br>
                <input type = "text" name = "email"><br>
                <input type = "submit" value = "reset pasword">
        </form>
        <a href = "signupController.php"><button>Sign Up</button></a>
    </div>
</body>
</html>