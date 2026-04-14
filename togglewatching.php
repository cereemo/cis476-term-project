<?php 
    require_once 'models/functions.php';
    require_once 'models/database.php';

    session_start();

    $price = htmlspecialchars(filter_input(INPUT_POST, "price"));
    $id = htmlspecialchars(filter_input(INPUT_POST, "id"));
    $mode = htmlspecialchars(filter_input(INPUT_POST, "mode"));

    //the simplest way I could think of to toggle watching was to make another page to handle the "form"
    if ($mode == "start") {
        startWatching($_SESSION["id"], $id, $price);
        header('Location: viewListingController.php?id='.$id);
    }
    else {
        stopWatching($_SESSION["id"], $id);
        header('Location: viewListingController.php?id='.$id);
    }
?>