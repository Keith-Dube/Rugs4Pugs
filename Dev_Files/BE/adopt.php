<?php
    session_start();
    require_once("connection.php");
    $RecordID = $_GET['RecordID'];

    $sql = "UPDATE adoptionrecord SET Status = 'Approved'  Where AdoptionRecordID = '$RecordID'";
    $res = $conn->query($sql);

    if ($res == FALSE){
        echo "Error with updating the table: ". $conn->error;
    } else {
        //inform user
        $getAnimalID = "SELECT * FROM adoptionrecord WHERE AdoptionRecordID = '$RecordID'";
        $animalRes = $conn->query($getAnimalID);
        $row = $animalRes->fetch_assoc();
        $userID = $row['UserID(Client)'];
        $admin = $_SESSION['username'];
        $animalID = $row['AnimalID'];
        $msg = "INSERT INTO notification (UserID, Title, Message, Date,Type,Sender) VALUES ('$userID','Adoption Application','Your adoption request for Animal ID: $animalID has been approved.',now(),4,'$adm')";
        $conn->query($msg);
        echo "<script>alert('Adoption request approved!'); <script>";
        header("Location: ../FE/Admin/AdoptionManagement.php");
    }
    $conn->close();
?>