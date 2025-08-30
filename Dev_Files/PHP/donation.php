<?php
    session_start();

    include 'connection.php';
    $usr = $_SESSION['username'];// for notification generation
    // If the user chooses to make an anonymous donation
    if (isset($_POST['anonymous'])) {
        $donor = "Anonymous";
        $anonymous = 1;
    } else {
        $donor = $_SESSION['username'];
        $anonymous = 0;
    }

    $amount = $_POST['amount'];
    $date = date('Y-m-d') ;

    if ($amount <= 0) {
        echo "<script>alert('Please enter a valid donation amount.');</script>";
        exit;
    }

    // Updated SQL Statement for changes
    $insertsql = "INSERT INTO donation (`UserID(Donor)`, Amount, Acknowledged, Date, Anonymous) 
                  VALUES ('$usr', '$amount', 0, '$date', '$anonymous')";

    $result = $conn->query($insertsql);

    if (!$result) {
        // header("Location: ../HTML/donationForm.html");
        echo "<script>alert('Error processing donation.');</script>";
    } else {
        echo "Thank you for your donation, $donor!";
        
        //Theo added this notification section. For now it just creates notifications for all donations. late it will only flag donations above a certain amount
        $type = 2;
        $Title = "Donation";
        $adm = "ADM250000";
        // Sender added by Munashe
        $sender = $donor;
        $msg  = "Donation of ZAR {$amount} from {$donor}";
        $date = date('Y-m-d h:i:s') ;
        $not_q = "INSERT INTO notification (UserID, Title, Message, Date, Type, Sender)
                  VALUES ('$adm','$Title','$msg','$date','$type','$sender')"; //sender is null. might wanna switch to prepare statements
        $res_n = $conn->query($not_q);
        if(!$res_n){
            echo "<script>alert('Error processing donation notification. Please try again later.');</script>";
            exit;
            // echo $conn->connect_error;
        } else {
            //notification sent successfully
        }

        //"Receipt" for client
        // Munashe: Possible notification message for receipt
        // $msg  = "Receipt for your donation of ZAR {$amount}";
        $not_q2 = "INSERT INTO notification (UserID, Title, Message, Date, Type, Sender)
                  VALUES ('$usr','$Title','$msg','$date','$type','$sender')"; //sender is null. might wanna switch to prepare statements
        $res_n1 = $conn->query($not_q2);
        if(!$res_n1){
            echo "<script>alert('Error processing donation notification. Please try again later.');</script>";
            exit;
            // echo $conn->connect_error;
        } else {
            //notification sent successfully
            header("Location: ../HTML/index (logged in).php");
        }
        
    }

    

    $conn->close();
?>