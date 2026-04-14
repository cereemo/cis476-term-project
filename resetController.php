<?php 
try {
    require_once 'models/functions.php';
    require_once 'models/database.php';

    session_start();

    $email = htmlspecialchars(filter_input(INPUT_POST, "email"));
    $password = htmlspecialchars(filter_input(INPUT_POST, "password"));
    $answer1 = htmlspecialchars(filter_input(INPUT_POST, "answer1"));
    $answer2 = htmlspecialchars(filter_input(INPUT_POST, "answer2"));
    $answer3 = htmlspecialchars(filter_input(INPUT_POST, "answer3"));

    $user = getUserFromEmail($email);
    if ($password !== "" && $email !== "" && $answer1 !== "" && $answer2 !== "" && $answer3 !== "") {
            if (validateQuestion1($user["ID"], $answer1) && validateQuestion2($user["ID"], $answer2) && validateQuestion3($user["ID"], $answer3)) {
                changePassword($user["ID"], $password);
                echo "successfully changed password";
            }
            else {
                echo "could not change password";
            }
    }

include("views/resetPassword.php");
}
catch (Exception $e) {
    $error_message = $e->getMessage();
    echo $error_message; 
    include('views/error.php');
}
?>