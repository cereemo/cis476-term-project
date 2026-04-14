<!doctype html>

<html>
<head>
    <meta charset = "utf-8">
    <title>List a Car</title>
    <link rel="shortcut icon" type="image/svg" href="favicon.svg"/> 
</head>
<body>
        <a href="listingController.php">list a car</a> 
        <a href="resultsController.php?ownerID=<?php echo $_SESSION["id"]?>">view your listings</a> 
        <a href="search.php">search cars</a> 
        <a href="messageUsersController.php">messages</a>
        <a href = "logout.php">log out</a> <br>
    <div>
        <h2>Enter Car Details</h2>
        <form action = "listingController.php" method = "post">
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
                <label>Avialability start date</label> <br>
                <input type = "date" name = "start"><br>
                <label>Availability end date</label> <br>
                <input type = "date" name = "end"><br>
                <input type = "submit" value = "List Car" class = "button">
                <!-- only required fields are price and location, everything else is optional -->
        </form>
    </div>
</body>
</html>