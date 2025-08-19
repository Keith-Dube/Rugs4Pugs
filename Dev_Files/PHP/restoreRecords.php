<?php 
    include 'connection.php';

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
    }
    $conn->close();
?>