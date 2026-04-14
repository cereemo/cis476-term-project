<!doctype html>

<html>
<head>
    <meta charset = "utf-8">
    <title>search cars</title>
    <link rel="shortcut icon" type="image/svg" href="favicon.svg"/> 
</head>
<body>
        <a href="listingController.php">list a car</a> 
        <a href="resultsController.php?ownerID=<?php echo $_SESSION["id"]?>">view your listings</a> 
        <a href="search.php">search cars</a> 
        <a href="messageUsersController.php">messages</a>
        <a href = "logout.php">log out</a> <br>
    <div>
        <h2>search details</h2>
        <form action = "resultsController.php" method = "get">
                <label>Model</label> <br>
                <input type = "text" name = "model"><br>
                <label>Year</label> <br>
                <input type = "text" name = "year"><br>
                <label>Mileage</label> <br>
                <input type = "text" name = "mileage"><br>
                <label>Pick-Up Location</label> <br>
                <input type = "text" name = "location"><br>
                <label>Rental Price per Day (dollars)</label> <br>
                <input type = "text" name = "price"><br>
                <label>Avialabile from</label> <br>
                <input type = "date" name = "start"><br>
                <label>Availabile to</label> <br>
                <input type = "date" name = "end"><br>
                <input type = "submit" value = "Search Cars" class = "button">
        </form>
    </div>
</body>
</html>