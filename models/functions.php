<?php
    function login ($email, $password) {
        global $database; 

        $query = "select email, password, ID from users where email=:email";
        $statement = $database->prepare($query);
        $statement->bindValue(":email", $email);
        $statement->execute();
        $user_list = $statement->fetch(); 
        $statement->closeCursor();

        if ($user_list == null) {
            return false;
        }
        else {
            if(strcmp($password, $user_list['password']) == 0) {
                $_SESSION['email'] = $user_list['email'];
                $_SESSION['id'] = $user_list['ID'];
                return true;
            }
            else {
                return false;
            }
        }
    }

    function signup($email, $password, $securityQuestion1, $securityAnswer1,  $securityQuestion2, $securityAnswer2,  $securityQuestion3, $securityAnswer3) {
        global $database;
        try {
            $query = "insert into users (email, password, securityQuestion1, securityAnswer1, securityQuestion2, securityAnswer2, securityQuestion3, securityAnswer3) values (:email, :password, :securityQuestion1, :securityAnswer1, :securityQuestion2, :securityAnswer2, :securityQuestion3, :securityAnswer3)";
    
            $statement = $database->prepare($query);
            $statement->bindValue(":email", $email);
            $statement->bindValue(":password", $password);
            $statement->bindValue(":securityQuestion1", $securityQuestion1);
            $statement->bindValue(":securityAnswer1", $securityAnswer1);
            $statement->bindValue(":securityQuestion2", $securityQuestion2);
            $statement->bindValue(":securityAnswer2", $securityAnswer2);
            $statement->bindValue(":securityQuestion3", $securityQuestion3);
            $statement->bindValue(":securityAnswer3", $securityAnswer3);
            $statement->execute(); 
            $statement->closeCursor();
            $_SESSION['email'] = $email;

            $query = "select ID from users where email=:email";
            $statement = $database->prepare($query);
            $statement->bindValue(":email", $email);
            $statement->execute(); 
            $id = $statement->fetch();
            $statement->closeCursor();
            $_SESSION['id'] = $id[0];
            return true;
        }
        catch (Exception $e) {
            echo '<script>console.log('. $e->getmessage() .')</script>';
            return false;
        }
    }
    function listCar($id, $model, $year, $mileage, $location, $price, $start, $end) {
        global $database; 
        try {
            $query = "insert into cars (ownerID, model, year, mileage, location, pricePerHour, startDate, endDate) values (:id, :model, :year, :mileage, :location, :price, :start, :end)";
            $statement = $database->prepare($query);
            $statement ->bindValue(":id", $id);
            $statement ->bindValue(":location", $location);
            $statement ->bindValue(":price", $price);
            $statement ->bindValue(":model", $model);
            $statement ->bindValue(":year", $year);
            $statement ->bindValue(":mileage", $mileage);
            $statement ->bindValue(":start", $start);            
            $statement ->bindValue(":end", $end);
            $statement->execute();

            $statement->closeCursor();
            return true; 
            //only required values are price and location, everything else will just be set to null if its not entered by the user
        }

        catch (Exception $e) {
            return false;
        }
    }

    function getListing($id) {
        global $database;

        try {
            $query = "select * from cars where ID=:id";
            $statement = $database->prepare($query);
            $statement ->bindValue(":id", $id);
            $statement->execute();
            $listing = $statement->fetchAll();
            $statement->closeCursor();

            return $listing; 
        }
        catch (Exception $e) {
            return false;
        }
    }

    function getOwnerName($id) {
        global $database;

        try {
            $query = "select email from users where ID=:id";
            $statement = $database->prepare($query);
            $statement ->bindValue(":id", $id);
            $statement->execute();
            $ownerEmail = $statement->fetchAll();
            $statement->closeCursor();

            return $ownerEmail[0][0]; 
            //fetch all always returns a 2 dimensional array, so we have to call it like this
        }
        catch (Exception $e) {
            return false;
        }
    }

    function getBookings($id) {
        global $database;

        try {
            $query = "select startDate, endDate from dates where carID=:id";
            $statement = $database->prepare($query);
            $statement ->bindValue(":id", $id);
            $statement->execute();
            $bookings = $statement->fetchAll();
            $statement->closeCursor();

            return $bookings; 
        }
        catch (Exception $e) {
            return false;
        }
    }
    function updateListing($id, $attribute, $value) {
        global $database;

        try {
            //you arent normally supposed to directly include variables in queries for security reasons
            //bind value puts in the variable as a variable, so SQL wont accept it as a value for the column name
            //the only other way to do this would be a  massive if or switch statement
            $query = "update cars set $attribute=:value where id=:id";
            $statement = $database->prepare($query);
            $statement ->bindValue(":id", $id);
            $statement ->bindValue(":value", $value);

            $statement->execute();
            $statement->closeCursor();

            //implementing observer pattern
            if($attribute == "pricePerHour") {
                $watching = getWatching($id);
                foreach($watching as $watcher) {
                    if ($watcher["price"] >= $value) {
                        sendMessage(2, $watcher["watcherID"], "car ID".$id."that you are watching just had a price change");
                    }
                }
            }
            else if($attribute == "startDate" || $attribute == "endDate") {
                $watching = getWatching($id);
                foreach($watching as $watcher) {
                    sendMessage(2, $watcher["watcherID"], "car ID".$id."that you are watching just had an availability change");
                }
            }

            return true; 
        }
        catch (Exception $e) {
            echo "<script> console.log('". $e->getMessage()."')</script>";
            return false;
        }
    }

    function searchCars($ownerID, $model, $year, $mileage, $location, $price, $start, $end) {
        //the only way I could think of doing this was to build the query
        //if nothing is set it will return all cars
        //otherwise it goes through each element and adds whatever is set to the query, before binding all the values
        global $database;
        $query = "select * from cars where";
        $firstElement = true; 
        if (!empty($ownerID) && !empty($model) && !empty($year) && !empty($mileage) && !empty($location) && !empty($price) && !empty($start) && !empty($end)) {
            return allCars(); 
        }
        if(!empty($ownerID)) {
            $query .= " ownerID=:ownerID ";
            $firstElement = false;
        }
        if(!empty($model)) {
            if (!$firstElement) {
                $query .= "and";
            }
            $query .= " model=:model ";
            $firstElement = false;
        }
        if(!empty($year)) {
            if (!$firstElement) {
                $query .= "and";
            }
            $query .= " year=:year ";
            $firstElement = false;
        }
        if(!empty($mileage)) {
            if (!$firstElement) {
                $query .= "and";
            }
            $query .= " mileage=:mileage ";
            $firstElement = false;
        }
        if(!empty($location)) {
            if (!$firstElement) {
                $query .= "and";
            }
            $query .= " location=:location ";
            $firstElement = false;
        }
        if(!empty($price)) {
            if (!$firstElement) {
                $query .= "and";
            }
            $query .= " pricePerHour=:price ";
            $firstElement = false;
        }
        if(!empty($start)) {
            if (!$firstElement) {
                $query .= "and";
            }
            $query .= " (startDate < :start or endDate > :start) ";
            $firstElement = false;            
        }
        if(!empty($end)) {
            if (!$firstElement) {
                $query .= "and";
            }
            $query .= " (startDate < :end or endDate > :end) ";
            $firstElement = false;            
        }
        $statement = $database->prepare($query);
        if(!empty($ownerID)) {
            $statement->bindValue(":ownerID", $ownerID);
        }
        if(!empty($model)) {
            $statement->bindValue(":model", $model);
        }
        if(!empty($year)) {
            $statement->bindValue(":year", $year);
        }
        if(!empty($mileage)) {
            $statement->bindValue(":mileage", $mileage);
        }
        if(!empty($location)) {
            $statement->bindValue(":location", $location);
        }
        if(!empty($price)) {
            $statement->bindValue(":price", $price);
        }
        if(!empty($start)) {
            $statement->bindValue(":start", $start);
        }
        if(!empty($end)) {
            $statement->bindValue(":end", $end);
        }

        $statement->execute();
        $cars = $statement->fetchAll();
        $statement -> closeCursor();

        return $cars; 
    }

    function allCars (){
        global $database;

        try {
            $query = "select * from cars";
            $statement = $database->prepare($query);
            $statement->execute();
            $cars = $statement->fetchAll();
            $statement->closeCursor();

            return $cars; 
        }
        catch (Exception $e) {
            return false;
        }
    }

    function book($id, $start, $end) {
        global $database;
        $bookings = getBookings($id);
        $car = getListing($id);
        //first we make sure that the start and end date the user has selected is in the availability window of the car
        if (($start > $car[0]["startDate"] && $start < $car[0]["endDate"]) && ($end > $car[0]["startDate"] && $end < $car[0]["endDate"])) {
            //then we make sure it doesnt overlap with any bookings
            if (isset($bookings) && !is_null($bookings) && !empty($bookings) && count($bookings) > 0) {
                foreach ($bookings as $booking) {
                    if (($start < $booking["startDate"] && $end < $booking["startDate"]) || ($start > $booking["endDate"] && $end > $booking["endDate"])) {}
                    else {
                        return false; 
                    }
                }
            }
            try {
                $query = "insert into dates (carID, startDate, endDate) values (:id, :start, :end)";
                $statement = $database->prepare($query);
                $statement->bindValue(":start", $start);
                $statement->bindValue(":end", $end);
                $statement->bindValue(":id", $id);
                $statement->execute();
                $statement->closeCursor();

                return true; 
            }
            catch (Exception $e) {
                echo "<script> console.log('". $e->getMessage()."')</script>";
                return false;
            }           
        } 
        else {
            return false; 
        }
    }

    function getMessagers($id) {
        global $database; 
        try {
            //we need a function that gets the IDs of all people the user has messages or has been messaged by the user
            //I dontknow how to m ake a sql query that would return senderID for some columns and reievers for others
            //so I had to make 2 queries and combine them
            $query = "select distinct senderID from messages where recieverID=:id";
            $statement = $database->prepare($query);
            $statement->bindValue(":id", $id);
            $statement->execute();
            $users = $statement->fetchAll();
            $statement->closeCursor();

            $query = "select distinct recieverID from messages where senderID=:id";
            $statement = $database->prepare($query);
            $statement->bindValue(":id", $id);
            $statement->execute();
            $users = array_merge($statement->fetchAll(), $users);
            $statement->closeCursor();
            $users = flattenArray($users);
            $users = array_unique($users);
            return $users;
        }
        catch (Exception $e) {
            echo "<script> console.log('". $e->getMessage()."')</script>";

        }
    }

    function flattenArray($array) {
        //need this for the previous function, array_unique doesnt work on 2 dimensional arrays
        $toReturn = array();
        foreach ($array as $element) {
            $toReturn[] = $element[0];
        }
        return $toReturn;
    }

    function getMessages($senderID, $recieverID){
        global $database; 
        try {
            $query = "select * from messages where (recieverID=:recieverID and senderID=:senderID) or (recieverID=:senderIDAgain and senderID=:recieverIDAgain)";
            $statement = $database->prepare($query);
            $statement->bindValue(":senderID", $senderID);
            $statement->bindValue(":recieverID", $recieverID);
            $statement->bindValue(":senderIDAgain", $senderID);
            $statement->bindValue(":recieverIDAgain", $recieverID);
            $statement->execute();
            $messages = $statement->fetchAll();
            $statement->closeCursor();

            return $messages; 
        }
        catch (Exception $e) {
            
        }
    }

    function hasUnreadMessages($viewerID, $senderID){
        global $database; 
        try {
            $query = "select distinct senderID from messages where recieverID=:viewerID and messageRead=false and senderID=:senderID";
            $statement = $database->prepare($query);
            $statement->bindValue(":senderID", $senderID);
            $statement->bindValue(":viewerID", $viewerID);
            $statement->execute();
            $users = $statement->fetchAll();
            $statement->closeCursor();

            if (count($users) > 0){
                return true; 
            }
            else {
                return false; 
            }

        }
        catch (Exception $e) {

        }
    }

    function readMessages($senderID, $recieverID){
        global $database; 
        try {
            $query = "update messages set messageRead=true where recieverID=:recieverID and senderID=:senderID and messageRead=false";
            $statement = $database->prepare($query);
            $statement->bindValue(":senderID", $senderID);
            $statement->bindValue(":recieverID", $recieverID);
            $statement->execute();
            $statement->closeCursor();
            return true; 
        }
        catch (Exception $e) {
            return false;
        }
    }

    function sendMessage($senderID, $recieverID, $message) {
    global $database;
        try {
            $query = "insert into messages (senderID, recieverID, message, messageRead) values (:senderID, :recieverID, :message, false)";
            $statement = $database->prepare($query);
            $statement->bindValue(":senderID", $senderID);
            $statement->bindValue(":recieverID", $recieverID);
            $statement->bindValue(":message", $message);

            $statement->execute();
            $statement->closeCursor();
            return true; 
        }
        catch (Exception $e) {
            echo "<script> console.log('". $e->getMessage()."')</script>";
            return false;
        }
    }

    function isWatching($userID, $carID) {
    global $database;
        try {
            $query = "select * from watching where watcherID=:userID and carID=:carID";
            $statement = $database->prepare($query);
            $statement->bindValue(":userID", $userID);
            $statement->bindValue(":carID", $carID);
            $statement->execute();
            $watching = $statement->fetchAll();
            $statement->closeCursor();
            if (count($watching) > 0 ) {
                return true;
            }
            else {
                return false; 
            }
        }
        catch (Exception $e) {
            return false;
        }
    }
    function startWatching($userID, $carID, $price) {
    global $database;
        try {
            $query = "insert into watching (watcherID, carID, price) values (:userID, :carID, :price)";
            $statement = $database->prepare($query);
            $statement->bindValue(":userID", $userID);
            $statement->bindValue(":carID", $carID);
            $statement->bindValue(":price", $price);
            $statement->execute();
            $statement->closeCursor();
        }
        catch (Exception $e) {
            return false;
        }
    }

    function stopWatching($userID, $carID) {
    global $database;
        try {
            $query = "delete from watching where watcherID=:userID and carID=:carID";
            $statement = $database->prepare($query);
            $statement->bindValue(":userID", $userID);
            $statement->bindValue(":carID", $carID);
            $statement->execute();
            $statement->closeCursor();
        }
        catch (Exception $e) {
            return false;
        }
    }
    function getWatching($carID) {
    global $database;
        try {
            $query = "select * from watching where carID=:carID";
            $statement = $database->prepare($query);
            $statement->bindValue(":carID", $carID);
            $statement->execute();
            $watching = $statement->fetchAll();
            $statement->closeCursor();
            return $watching;
        }
        catch (Exception $e) {
            return false;
        }
    }

    function validateQuestion1($id, $answer) {
    global $database;
        try {
            $query = "select * from users where ID=:id";
            $statement = $database->prepare($query);
            $statement->bindValue(":id", $id);
            $statement->execute();
            $userInfo = $statement->fetchAll();
            $statement->closeCursor();
            if ($answer == $userInfo[0]["securityAnswer1"]) {
                return true; 
            }
        }
        catch (Exception $e) {
            return false;
        }
    }
    function validateQuestion2($id, $answer) {
    global $database;
        try {
            $query = "select * from users where ID=:id";
            $statement = $database->prepare($query);
            $statement->bindValue(":id", $id);
            $statement->execute();
            $userInfo = $statement->fetchAll();
            $statement->closeCursor();
            if ($answer == $userInfo[0]["securityAnswer2"]) {
                return true; 
            }
        }
        catch (Exception $e) {
            return false;
        }
    }
    function validateQuestion3($id, $answer) {
    global $database;
        try {
            $query = "select * from users where ID=:id";
            $statement = $database->prepare($query);
            $statement->bindValue(":id", $id);
            $statement->execute();
            $userInfo = $statement->fetchAll();
            $statement->closeCursor();
            if ($answer == $userInfo[0]["securityAnswer3"]) {
                return true; 
            }
        }
        catch (Exception $e) {
            return false;
        }
    }

    function getUserFromEmail($email) {
        global $database; 

        $query = "select * from users where email=:email";
        $statement = $database->prepare($query);
        $statement->bindValue(":email", $email);
        $statement->execute();
        $user = $statement->fetch(); 
        $statement->closeCursor();

        return $user;
    }

    function changePassword($id, $password) {
        global $database; 

        $query = "update users set password=:password where ID=:id";
        $statement = $database->prepare($query);
        $statement->bindValue(":password", $password);
        $statement->bindValue(":id", $id);
        $statement->execute();
        $statement->closeCursor();

        return true; 
    }
?>