<!doctype html>

<html>
<head>
    <meta charset = "utf-8">
    <title>Manage Listing</title>
    <link rel="shortcut icon" type="image/svg" href="favicon.svg"/> 
</head>
<body>
        <a href="listingController.php">list a car</a> 
        <a href="resultsController.php?ownerID=<?php echo $_SESSION["id"]?>">view your listings</a> 
        <a href="search.php">search cars</a> 
        <a href="messageUsersController.php">messages</a>
        <a href = "logout.php">log out</a> <br>
    <a href = "viewListingController.php?id=<?php echo $_SESSION["carID"] ?>">go back to listing</a> 
    <div>
        <p>current values: </p> 
        <p>model: <?php echo $carInfo[0]["model"]; ?></p>
        <p>year: <?php echo $carInfo[0]["year"]; ?></p>
        <p>mileage: <?php echo $carInfo[0]["mileage"]; ?></p> 
        <p>pick up location: <?php echo $carInfo[0]["location"]; ?></p> 
        <p>price: $<?php echo $carInfo[0]["pricePerHour"]; ?></p> 
        <p>Availability start date: $<?php echo $carInfo[0]["startDate"]; ?></p>
        <p>Availability end date: $<?php echo $carInfo[0]["endDate"]; ?></p>
        <form action = "manageController.php" method = "post">
                <label>Attribute to change:</label>
                <select name = "attribute"> 
                    <option value="model">model</option>
                    <option value="year">year</option>
                    <option value="mileage">mileage</option>
                    <option value="location">pick up location</option>
                    <option value="pricePerHour">price per day</option>
                </select><br>
                <label>New Value:</label>
                <input type = "text" name = "value"><br>

                <input type = "submit" value = "update listing">
        </form>
        <form action = "manageController.php" method = "post">
                <label>change start or end of availability window</label>
                <select name = "attribute"> 
                    <option value="startDate">start</option>
                    <option value="endDate">end</option>
                </select><br>
                <label>New Value:</label>
                <input type = "date" name = "value"><br>
            
                <input type = "submit" value = "update listing">
                <!-- had to split the forms for updating an attribute and availability because I need to use a calender picker -->
        </form>
    </div>
</body>
</html>