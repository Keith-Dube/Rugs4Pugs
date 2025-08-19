<?php 
    include 'connection.php';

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
    }
    $conn->close();
?>