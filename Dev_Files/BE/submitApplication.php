<?php
    require_once("connection.php");

    $adm = "ADM250000";
    $Title = "Volunteer Application";
    $msg =
        "First Name: {$_POST['volunteer_name']}<br>
        Surname: {$_POST['volunteer_surname']}<br>
        Email: {$_POST['volunteer_email']}<br>
        Phone Number: {$_POST['volunteer_phone_number']}<br>
        Motivation: {$_POST['volunteer_motivation']}";
    $date = date('Y-m-d');
    $type = 4;
    $sender = 'CLV257823';

    $sql = "INSERT INTO notification (UserID, Title, Message, Date, Type, Sender) 
            VALUES ('$adm', '$Title', '$msg', '$date', '$type', '$sender')";

    $result = $conn->query($sql);
    if($result)
        header("Location: ../FE/communityEngagement(client).php?success=true");
    else
        header("Location: ../FE/communityEngagement(client).php?success=false");
    $conn->close();
?>