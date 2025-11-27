<?php 
    require_once("connection.php");

    if(isset($_GET['AnimalID'])){
        $id = $_GET['AnimalID'];
        $query = "UPDATE animal SET Deleted = FALSE WHERE AnimalID = '$id'";
        $result = $conn->query($query);

        if($result){
            echo "Record restored";
        }
        else{
            echo "<script>alert('Record could not be restored. Retry')</scripts>";
        }
        header("Location:viewAnimals.php");
    } else if(isset($_GET['TreatmentID'])){
        $id = $_GET['TreatmentID'];
        $query = "UPDATE treatment SET Deleted = FALSE WHERE TreatmentID = '$id'";
        $result = $conn->query($query);

        if($result){
            echo "Record restored";
        }
        else{
            echo "<script>alert('Record could not be restored. Retry')</scripts>";
        }
        header("Location:../FE/medicalRecords.php");
    } else if(isset($_GET['UserID'])){
        $id = $_GET['UserID'];
        $query = "UPDATE user SET Deleted = FALSE WHERE UserID = '$id'";
        $result = $conn->query($query);

        if($result){
            echo "Record restored";
        }
        else{
            echo "<script>alert('Record could not be restored. Retry')</scripts>";
        }
        header("Location:../FE/Admin/userManagement.php");



    }
    $conn->close();
?>