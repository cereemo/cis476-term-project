<?PHP 
try {
    session_start(); 
    require_once 'models/functions.php';
    require_once 'models/database.php';
    $id = htmlspecialchars(filter_input(INPUT_GET, "id"));

    $carInfo =  getListing($id);
    $bookings = getBookings($id);
    $ownerEmail = getOwnerName($carInfo[0]["ownerID"]);
    $_SESSION["carID"] = $id;
    include('views/singleListing.php');

}
catch (Exception $e) {
    $error_message = $e->getMessage();
    echo $error_message; 
    include('views/error.php');
}
?>