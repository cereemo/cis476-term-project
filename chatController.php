<?php 
try {
    
    session_start(); 
    require_once 'models/functions.php';
    require_once 'models/database.php';

    $id = htmlspecialchars(filter_input(INPUT_GET, "id"));
    $messageToSend = htmlspecialchars(filter_input(INPUT_POST, "message"));
    readMessages($id, $_SESSION["id"]);
    $messages = getMessages($_SESSION["id"], $id);

    if(isset($messageToSend) && !empty($messageToSend) && $messageToSend !== "") {
        sendMessage($_SESSION["id"], $id, $messageToSend);
        header('Location: chatController.php?id='.$id);
    }
    
    include('views/chat.php');

}
catch (Exception $e) {
    $error_message = $e->getMessage();
    echo $error_message; 
    include('views/error.php');
}
?>