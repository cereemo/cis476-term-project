<?php 
try {
    require_once 'models/functions.php';
    require_once 'models/database.php';

    session_start();

    $model = htmlspecialchars(filter_input(INPUT_GET, "model"));
    $year = htmlspecialchars(filter_input(INPUT_GET, "year"));
    $mileage = htmlspecialchars(filter_input(INPUT_GET, "mileage"));
    $location = htmlspecialchars(filter_input(INPUT_GET, "location"));
    $price = htmlspecialchars(filter_input(INPUT_GET, "price"));
    $start = htmlspecialchars(filter_input(INPUT_GET, "start"));
    $end = htmlspecialchars(filter_input(INPUT_GET, "end"));
    $ownerID = htmlspecialchars(filter_input(INPUT_GET,"ownerID"));

    $cars = searchCars($ownerID, $model, $year, $mileage, $location, $price, $start, $end);

include("views/results.php");
}
catch (Exception $e) {
    $error_message = $e->getMessage();
    echo $error_message; 
    include('views/error.php');
}
?>