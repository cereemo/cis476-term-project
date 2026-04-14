<?php 
try {
    require_once 'models/functions.php';
    require_once 'models/database.php';

    session_start();

    $attribute = htmlspecialchars(filter_input(INPUT_POST, "attribute"));
    $value = htmlspecialchars(filter_input(INPUT_POST, "value"));
    $carInfo = getListing($_SESSION["carID"]);

    //its technically possible to reach this page for a car that you do not own, so I perform another check to make sure you really own it
    if ($attribute != "" && $value != "" && getListing($_SESSION['carID'])[0]['ownerID'] == $_SESSION['id']) {
        if (updateListing($_SESSION["carID"], $attribute, $value)) {
            header('Location: manageController.php');
        }
    }
include("views/manageListing.php");
}
catch (Exception $e) {
    $error_message = $e->getMessage();
    echo $error_message; 
    include('views/error.php');
}
?>