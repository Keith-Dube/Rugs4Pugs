<?php 
    session_start();

    require_once("connection.php");
    $usr = $_SESSION['username'];
    $animalID = $_GET['AnimalID'];

    if (isset($_GET['id'])) {
        $adoptionID = $_GET['id'];
        $sql = "DELETE FROM adoptionrecord WHERE AdoptionRecordID = '$adoptionID'";
        $conn->query($sql);
        $updateAnimal = "UPDATE animal SET Adopted = FALSE WHERE AnimalID = '$animalID'";
        $conn->query($updateAnimal);
        echo "<script>alert('Adoption application withdrawn.'); window.location.href='../FE/Client/Applications.php';</script>";
        exit();
    }

    $adm = "ADM250000";
    $sql = "INSERT INTO adoptionrecord (`UserID(Admin)`, `UserID(Client)`, AnimalID, Date) VALUES ('$adm','$usr', '$animalID', now())";
    $result = $conn->query($sql);
    if($result === TRUE){
        $updateAnimal = "UPDATE animal SET Adopted = TRUE WHERE AnimalID = '$animalID'";
        $conn->query($updateAnimal);
        echo "<script>alert('Adoption application submitted successfully!'); window.location.href='../FE/Client/Adoptions.php';</script>";
    }
    else{
        echo "<script>alert('Error submitting adoption application. Please try again.'); window.location.href='../FE/Client/Adoptions.php';</script>";
    }
    $conn->close();
?>
