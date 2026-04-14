<?php 
try {
    
    session_start(); 
    require_once 'models/functions.php';
    require_once 'models/database.php';

    $users = getMessagers($_SESSION["id"]);

    include('views/messageUsers.php');

}
catch (Exception $e) {
    $error_message = $e->getMessage();
    echo $error_message; 
    include('views/error.php');
}
?>