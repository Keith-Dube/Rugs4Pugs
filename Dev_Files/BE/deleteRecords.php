<?php 
    session_start();
    require_once("connection.php");

    if(isset($_GET['AnimalID'])){
        $id = $_GET['AnimalID'];
        $query = "UPDATE animal SET Deleted = TRUE WHERE AnimalID = '$id'";
        $result = $conn->query($query);

        if($result){
            echo "Record deleted";
        }
        else{
            echo "<script>alert('Record could not be deleted. Retry')</scripts>";
        }
        header("Location:viewAnimals.php");
    } else if(isset($_GET['TreatmentID'])){
        $id = $_GET['TreatmentID'];
        $query = "UPDATE treatment SET Deleted = TRUE WHERE TreatmentID = '$id'";
        $result = $conn->query($query);

        if($result){
            echo "Record deleted";
        }
        else{
            echo "<script>alert('Record could not be deleted. Retry')</scripts>";
        }
        header("Location:../FE/medicalRecords.php");
    }
    else if(isset($_GET['UserID'])){
        $id = $_GET['UserID'];
        if (!($id == $_SESSION['username'])) {
            $query = "UPDATE user SET Deleted = TRUE WHERE UserID = '$id'";
            $result = $conn->query($query);
            if($result){
                echo "Record deleted";
            }
            else{
                echo "<script>alert('Record could not be deleted. Retry')</scripts>";
            }
            header("Location:../FE/Admin/userManagement.php");
        } else {
            header("Location:../FE/Admin/userManagement.php?error=You+cannot+delete+your+own+account+while+logged+in.");
        }
    }
    $conn->close();
?>