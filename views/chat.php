<!doctype html>

<html>
    <head>
        <meta charset = "utf-8">
        <title>messages</title>      
        <link rel="shortcut icon" type="image/svg" href="favicon.svg"/> 
    </head>

    <body>
        <a href="listingController.php">list a car</a> 
        <a href="resultsController.php?ownerID=<?php echo $_SESSION["id"]?>">view your listings</a> 
        <a href="search.php">search cars</a> 
        <a href="messageUsersController.php">messages</a>
        <a href = "logout.php">log out</a> <br>

        <p>currently messaging <?php echo getOwnerName($id)?></p>
        <?php foreach($messages as $message):?>
            <p> 
                <?php echo getOwnerName($message["senderID"]) .": ". $message["message"];?>
            </p>
        <?php endforeach;?>

        <form action="chatController.php?id=<?php echo $id;?>" method="post">
            <label>message: </label>
            <input type = "text" name = "message">
            <input type = "submit" value = "send message">
        </form>
    </body>
</html>