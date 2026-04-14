<!doctype html>

<html>
<head>
    <meta charset = "utf-8">
    <title>Signup Page</title>
    <link rel="shortcut icon" type="image/svg" href="favicon.svg"/> 
</head>
<body>
    <div>
        <h2> Sign up</h2> <br>
        <form action = "signupController.php" method = "post">
                <label>Email Address:</label>
                <input type = "text" name = "email"><br>
                <label>Password:</label>
                <input type = "password" name = "password"><br>

                <label>Security Question 1:</label>
                <input type = "text" name = "securityQuestion1"><br>
                <label>Answer:</label>
                <input type = "text" name = "securityAnswer1"><br>

                <label>Security Question 2:</label>
                <input type = "text" name = "securityQuestion2"><br>
                <label>Answer:</label>
                <input type = "text" name = "securityAnswer2"><br>

                <label>Security Question 3:</label>
                <input type = "text" name = "securityQuestion3"><br>
                <label>Answer:</label>
                <input type = "text" name = "securityAnswer3"><br>
                <input type = "submit" value = "Sign up">
        </form>
        <a href = "loginController.php"><button>Log in</button></a>
    </div>
</body>
</html>