<?PHP 
try {
    session_start(); 
    require_once 'models/functions.php';
    require_once 'models/database.php';
    $id = htmlspecialchars(filter_input(INPUT_POST, "id"));
    $start = htmlspecialchars(filter_input(INPUT_POST, "start"));
    $end = htmlspecialchars(filter_input(INPUT_POST, "end"));
    $confirming = htmlspecialchars(filter_input(INPUT_POST, "confirming"));

    $carInfo =  getListing($id);
    $bookings = getBookings($id);
    $ownerEmail = getOwnerName($carInfo[0]["ownerID"]);

    $interval = date_create($start)->diff(date_create($end));
    $price = ((int)$interval->format('%a') + 1) * $carInfo[0]["pricePerHour"];
    //all the dates are stored as date objects, so we can find the difference with an interval. we can convert it into integer format, but it still needs to be treated as an int so thats what the typecast is for 
    // the difference between dates wont include the first date, (ie 5 - 11 is only 6 days difference despite being 7 days) so we have to add 1

    if(isset($start) && isset($end) && $confirming == "true") {
        if(book($id, $start, $end)) {
            sendMessage(2, $_SESSION["id"], "you have successfully booked car ".$id);
            sendMessage(2, $carInfo[0]["ownerID"], "your car ID".$id."has just been booked by user ".$_SESSION["id"]);
            header('Location: viewListingController.php?id='.$id);
        }
        else {
            echo "<b>booking failed, car is already booked for those dates</b>";
        }
    }
    include('views/booking.php');

}
catch (Exception $e) {
    $error_message = $e->getMessage();
    echo $error_message; 
    include('views/error.php');
}
?>