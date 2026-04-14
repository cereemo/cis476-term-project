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
        <p>owner: <?php echo $ownerEmail; ?></p>
        <p>model: <?php echo $carInfo[0]["model"]; ?></p>
        <p>year: <?php echo $carInfo[0]["year"]; ?></p>
        <p>mileage: <?php echo $carInfo[0]["mileage"]; ?></p>
        <p>pick up location: <?php echo $carInfo[0]["location"]; ?></p>
        <p>price: $<?php echo $carInfo[0]["pricePerHour"]; ?></p>
        <p>Availability start date: $<?php echo $carInfo[0]["startDate"]; ?></p>
        <p>Availability end date: $<?php echo $carInfo[0]["endDate"]; ?></p>

        <?php if (is_null($bookings)) :?>  
            <p>there are no bookings for this car currently</p>
        <?php else: ?>
            <?php foreach($bookings as $booking): ?>
                <p>booked from <?php echo $booking["startDate"]?> to <?php echo $booking["endDate"]?></p>
            <?php endforeach; ?>
        <?php endif; ?>

        <form action = "bookingController.php" method = "post">
                <input type = "hidden" name = "id" value = "<?php echo $id;?>">
                <input type = "hidden" name = "confirming" value = "false">

                <label>Book from</label> <br>
                <input type = "date" name = "start"><br>
                <label>to</label> <br>
                <input type = "date" name = "end"><br>

                <input type = "submit" value = "book car">
        </form>
        
        <?php if ($_SESSION['id'] == $carInfo[0]["ownerID"]) : ?>
        <p> <a href="manageController.php">manage listing</a> </p>
        <?php endif; ?>

        <?php if(isWatching($_SESSION["id"], $id)) :?>
            <form action = "toggleWatching.php" method="post">
                <input type="hidden" name="id" value="<?php echo $id;?>">
                <input type="hidden" name="mode" value="stop">
                <input type="submit" value = "stop watching">
            </form>
        <?php else: ?>
            <form action = "toggleWatching.php" method="post">
                <input type="hidden" name="id" value="<?php echo $id;?>">
                <input type="hidden" name="mode" value="start">
                <label>watch price</label>
                <input type = "text" name = "price">
                <input type="submit" value = "start watching">
            </form>
        <?php endif; ?>

        <p><a href="chatController.php?id=<?php echo $carInfo[0]["ownerID"]; ?>">message owner</a></p>

    </div>
</body>
</html>