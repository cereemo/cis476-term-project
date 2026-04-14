<?php 
try {
    require_once 'models/functions.php';
    require_once 'models/database.php';

    session_start();

    $email = htmlspecialchars(filter_input(INPUT_POST, "email"));
    $password = htmlspecialchars(filter_input(INPUT_POST, "password"));
    $securityQuestion1 = htmlspecialchars(filter_input(INPUT_POST, "securityQuestion1"));
    $securityAnswer1 = htmlspecialchars(filter_input(INPUT_POST, "securityAnswer1"));
    $securityQuestion2 = htmlspecialchars(filter_input(INPUT_POST, "securityQuestion2"));
    $securityAnswer2 = htmlspecialchars(filter_input(INPUT_POST, "securityAnswer2"));
    $securityQuestion3 = htmlspecialchars(filter_input(INPUT_POST, "securityQuestion3"));
    $securityAnswer3 = htmlspecialchars(filter_input(INPUT_POST, "securityAnswer3"));
    if ($password != "" && $email != "" && $securityQuestion1 != "" && $securityAnswer1 != "" && $securityQuestion2 != "" && $securityAnswer2 != "" && $securityQuestion3 != "" && $securityAnswer3 != "") {
        if (signup($email, $password, $securityQuestion1, $securityAnswer1,  $securityQuestion2, $securityAnswer2,  $securityQuestion3, $securityAnswer3)) {
            $_SESSION['is_logged_in'] = true; 
            header('Location: homepageController.php');
        }
    }

include("views/signup.php");
}
catch (Exception $e) {
    $error_message = $e->getMessage();
    echo $error_message; 
    include('views/error.php');
}
?>