<?php 
try {
    require_once 'models/functions.php';
    require_once 'models/database.php';

    session_start();

    $model = htmlspecialchars(filter_input(INPUT_POST, "model"));
    $year = htmlspecialchars(filter_input(INPUT_POST, "year"));
    $mileage = htmlspecialchars(filter_input(INPUT_POST, "mileage"));
    $location = htmlspecialchars(filter_input(INPUT_POST, "location"));
    $price = htmlspecialchars(filter_input(INPUT_POST, "price"));
    $start = htmlspecialchars(filter_input(INPUT_POST, "start"));
    $end = htmlspecialchars(filter_input(INPUT_POST, "end"));

    //if mandatory variables arent assigned, it wont try to use sql
    if ($price != "" && $location != "") {
        if (listCar($_SESSION['id'], $model, $year, $mileage, $location, $price, $start, $end)) {
            header('Location: homepageController.php');
        }
    }
include("views/listing.php");
}
catch (Exception $e) {
    $error_message = $e->getMessage();
    echo $error_message; 
    include('views/error.php');
}
?>