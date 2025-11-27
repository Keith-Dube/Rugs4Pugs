<?php 
    session_start();
    require_once("connection.php");
    $RecordID = $_GET['RecordID'];
    $adm = $_SESSION['username'];

    $sql = "UPDATE adoptionrecord SET Status = 'Rejected' Where AdoptionRecordID = '$RecordID'";
    $res = $conn->query($sql);

    if ($res == FALSE){
        echo "Error with updating the table: ". $conn->error;
    } else {
        //get animal ID to update animal table
        $getAnimalID = "SELECT * FROM adoptionrecord WHERE AdoptionRecordID = '$RecordID'";
        $animalRes = $conn->query($getAnimalID);
        $animalRow = $animalRes->fetch_assoc();
        $animalID = $animalRow['AnimalID'];
        $updateAnimal = "UPDATE animal SET Adopted = FALSE WHERE AnimalID = '$animalID'";
        $conn->query($updateAnimal);
        //inform user
        $userID = $animalRow['UserID(Client)'];
        $msg = "INSERT INTO notification (UserID, Title, Message, Date,Type,Sender) VALUES ('$userID','Adoption Application','Your adoption request for Animal ID: $animalID has been rejected.',now(),4,'$adm')";
        $conn->query($msg);
        echo "<script>alert('Adoption request rejected!'); <script>";
        
        header("Location: ../FE/Admin/AdoptionManagement.php");
    }
    $conn->close();
?>