<?php
session_start(); 
    if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in']) {
        header('Location: homepageController.php');
    }
    else {
        header('Location: loginController.php' );

    }
?>