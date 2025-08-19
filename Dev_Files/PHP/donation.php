<?php
    include 'connection.php';

    $donor = $_POST['username'];
    $amount = $_POST['amount'];
    $date = date('Y-m-d') ;

    if ($amount <= 0) {
        echo "<script>alert('Please enter a valid donation amount.');</script>";
        exit;
    }

    $insertsql = "INSERT INTO donation (Amount, DonorID, Acknowledged, Date) 
                  VALUES ('$amount', '$donor', 0, '$date')";

    $result = $conn->query($insertsql);

    if (!$result) {
        // header("Location: ../HTML/donationForm.html");
        echo "<script>alert('Error processing donation. Please try again later.');</script>";
    } else {
        echo "Thank you for your donation, $donor!";
        
        //Theo added this notification section. For now it just creates notifications for all donations. late it will only flag donations above a certain amount
        $type = 2;
        $Title = "Donation";
        $Sender = 'donations';
        $adm = "ADM250000";
        $msg  = "Donation of ZAR {$amount} from {$donor}";
        $date = date('Y-m-d h:i:s') ;
        $not_q = "INSERT INTO notification (AdminID, Title, Message, Date, Type, Sender)
                VALUES ('$adm','$Title','$msg','$date',$type,'$Sender')";
        $res_n = $conn->query($not_q);
        if(!$res_n){
            echo "<script>alert('Error processing donation notification. Please try again later.');</script>";
            // echo $conn->connect_error;
        } else {
            //notification sent successfully
        }

        //end of Theo section 
    }

    

    $conn->close();
?>