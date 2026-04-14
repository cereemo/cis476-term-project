<!doctype html>

<html>
<head>
    <meta charset = "utf-8">
    <title>Reset Password</title>
    <link rel="shortcut icon" type="image/svg" href="favicon.svg"/> 
</head>
<body>
    <div>
        <h2>reset password</h2>
        <form action = "resetController.php" method = "post">
                <input type = "hidden" name = "email" value = "<?php echo $email;?>">
                <label>security question 1: <?php echo $user["securityQuestion1"]?></label>
                <input type = "text" name = "answer1"> <br>
                <label>security question 2: <?php echo $user["securityQuestion2"]?></label>
                <input type = "text" name = "answer2"> <br>
                <label>security question 3: <?php echo $user["securityQuestion3"]?></label>
                <input type = "text" name = "answer3"> <br>
                <label>New Password</label> <br>
                <input type = "password" name = "password"><br>
                <input type = "submit" value = "reset">
        </form>
        <a href = "signupController.php"><button>Sign Up</button></a>
        <a href = "loginController.php"><button>Log in</button></a>

    </div>
</body>
</html>