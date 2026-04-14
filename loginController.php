<?php 
try {
    require_once 'models/functions.php';
    require_once 'models/database.php';

    session_start();

    $email = htmlspecialchars(filter_input(INPUT_POST, "email"));
    $password = htmlspecialchars(filter_input(INPUT_POST, "password"));

    if ($email != "" && $password != "") {
        if (login($email, $password)) {
            $_SESSION['is_logged_in'] = true; 
            header('Location: homepageController.php');
        }
    }
include("views/login.php");
}
catch (Exception $e) {
    $error_message = $e->getMessage();
    echo $error_message; 
    include('views/error.php');
}
?>