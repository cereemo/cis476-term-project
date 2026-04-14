<!doctype html>

<html>
    <head>
        <meta charset = "utf-8">
        <title>Messages</title>      
        <link rel="shortcut icon" type="image/svg" href="favicon.svg"/> 
    </head>

    <body>
        <a href="listingController.php">list a car</a> 
        <a href="resultsController.php?ownerID=<?php echo $_SESSION["id"]?>">view your listings</a> 
        <a href="search.php">search cars</a> 
        <a href="messageUsersController.php">messages</a>
        <a href = "logout.php">log out</a> <br>
        <?php foreach($users as $user):?>
            <p> 
                <a href = "chatController.php?id=<?php echo $user;?>">
                    <?php 
                    echo getOwnerName($user);
                    if (hasUnreadMessages($_SESSION["id"], $user)) {
                        echo "(!)"; //displays notification if there is an unread message
                    }
                    ?>
                </a> 
            </p>
        <?php endforeach;?>
    </body>
</html>