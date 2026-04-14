<!doctype html>

<html>
<head>
    <meta charset = "utf-8">
    <title>error Page</title>
    <link rel="shortcut icon" type="image/svg" href="favicon.svg"/>
</head>
<body>
    <h2>this is an error</h2> <br>
        <a href="listingController.php">list a car</a> 
        <a href="resultsController.php?ownerID=<?php echo $_SESSION["id"]?>">view your listings</a> 
        <a href="search.php">search cars</a> 
        <a href="messageUsersController.php">messages</a>
        <a href = "logout.php">log out</a> <br>
</body>
</html>