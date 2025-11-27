<?php 
    require_once("connection.php");
    //get contact details
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $msg = $_POST['message'];
    $admin = 'ADM250000';

    $message = "From: ".$name.", ".$email."<br>".$subject."<br>".$msg;
    $date = date('Y-m-d H:i:s');      //format might be wrong way around

    //add to notifications table: notificationID auo increments
    $query = "INSERT INTO notification (UserID, Title, Message, Date, Type, Sender, Opened)        
              VALUES ('$admin', 'Contact Form Message', '$message', '$date', '5', '$email', 0)";
    $result = $conn->query($query);
    if(!$result){
        die("Error loading message" . $conn->error);
    }
    else{
        echo "Message sent successfully";
        //navigate back to home page using header idk
        echo "<br><a href='../FE/index.html'>Return to Homepage</a>";
    }

    $conn->close();
    //navigate to home page



?>