<!doctype html>

<html>
<head>
    <meta charset = "utf-8">
    <title>View Listings</title>
    <link rel="shortcut icon" type="image/svg" href="favicon.svg"/> 
</head>
<body>
        <a href="listingController.php">list a car</a> 
        <a href="resultsController.php?ownerID=<?php echo $_SESSION["id"]?>">view your listings</a> 
        <a href="search.php">search cars</a> 
        <a href="messageUsersController.php">messages</a>
        <a href = "logout.php">log out</a> <br>
    <div>
        <?php foreach($cars as $car): ?>
            <p>owner: <?php echo getOwnerName($car["ownerID"]); ?></p>
            <p>model: <?php echo $car["model"]; ?></p>
            <p>year: <?php echo $car["year"]; ?></p>
            <p>mileage: <?php echo $car["mileage"]; ?></p>
            <p>pick up location: <?php echo $car["location"]; ?></p>
            <p>price: $<?php echo $car["pricePerHour"]; ?></p>
            <p>Availability start date: $<?php echo $car["startDate"]; ?></p>
            <p>Availability end date: $<?php echo $car["endDate"]; ?></p>
            <?php $bookings = getBookings($car["ID"])?>
            <?php if (is_null($bookings)) :?>  
                <p>there are no bookings for this car currently</p>
            <?php else: ?>
                <?php foreach($bookings as $booking): ?>
                    <p>booked from <?php echo $booking["startDate"];?> to <?php echo $booking["endDate"];?></p>
                <?php endforeach; ?>
            <?php endif; ?>
            <p> <a href="viewListingController.php?id=<?php echo $car["ID"];?>">view listing</a> </p>
        <?php endforeach; ?>
        <!-- mostly reused from the single listing page, but with a few elements removed -->
    </div>
</body>
</html>