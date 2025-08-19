<?php 
    require "connection.php";
    //get contact details
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $msg = $_POST['message'];
    $admin = 'ADM250000';

    $message = "From: ".$email."<br>".$subject."<br>".$msg;
    $date = date('d-m-Y');      //format might be wrong way around

    //add to notifications table: notificationID auo increments
    $query = "INSERT INTO notifications ('AdminID','Message','Date')        
              VALUES ({$admin},{$message},{$date})";
    $result = $conn->query($query);
    if(!$result){
        die("Error loading message");
    }
    else{
        echo "Message sent successfully";
        //navigate back to home page using headewr idk
    }

    $conn->close();
    //navigate to home page



?>