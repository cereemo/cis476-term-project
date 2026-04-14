<!doctype html>

<html>
    <head>
        <meta charset = "utf-8">
        <title>Home Page</title>      
        <link rel="shortcut icon" type="image/svg" href="favicon.svg"/> 
    </head>

    <body>
        <a href="listingController.php">list a car</a> 
        <a href="resultsController.php?ownerID=<?php echo $_SESSION["id"]?>">view your listings</a> 
        <a href="search.php">search cars</a> 
        <a href="messageUsersController.php">messages</a>
        <a href = "logout.php">log out</a>
    </body>
</html>