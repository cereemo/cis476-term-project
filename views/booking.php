<!doctype html>

<html>
<head>
    <meta charset = "utf-8">
    <title>Listing</title>
    <link rel="shortcut icon" type="image/svg" href="favicon.svg"/> 
</head>
<body>
        <a href="listingController.php">list a car</a> 
        <a href="resultsController.php?ownerID=<?php echo $_SESSION["id"]?>">view your listings</a> 
        <a href="search.php">search cars</a> 
        <a href="messageUsersController.php">messages</a>
        <a href = "logout.php">log out</a> <br>
    <div>
        <a href = "viewListingController.php?id=<?php echo $_SESSION["carID"] ?>">go back to listing</a> 
        <p>book this car?</p>
        <p>owner: <?php echo $ownerEmail; ?></p>
        <p>model: <?php echo $carInfo[0]["model"]; ?></p>
        <p>year: <?php echo $carInfo[0]["year"]; ?></p>
        <p>mileage: <?php echo $carInfo[0]["mileage"]; ?></p>
        <p>pick up location: <?php echo $carInfo[0]["location"]; ?></p>
        <p>price: $<?php echo $carInfo[0]["pricePerHour"]; ?></p>
        <p>Availability start date: $<?php echo $carInfo[0]["startDate"]; ?></p>
        <p>Availability end date: $<?php echo $carInfo[0]["endDate"]; ?></p>
        <!-- need a safe guard so it doesnt error out or display null if there are no bookings -->
        <?php if (is_null($bookings)) :?>  
            <p>there are no bookings for this car currently</p>
        <?php else: ?>
            <?php foreach($bookings as $booking): ?>
                <p>booked from <?php echo $booking["startDate"]?> to <?php echo $booking["endDate"]?></p>
            <?php endforeach; ?>
        <?php endif; ?>

        <form action = "bookingController.php" method = "post">
                <input type = "hidden" name = "id" value = "<?php echo $id;?>">
                <input type = "hidden" name = "start" value = "<?php echo $start;?>">
                <input type = "hidden" name = "end" value = "<?php echo $end;?>">

                <input type = "hidden" name = "confirming" value = "true">
            <input type = "submit" value = "book car for <?php echo $price?>">
        </form>

    </div>
</body>
</html>