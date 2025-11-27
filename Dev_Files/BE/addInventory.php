<?php 
    session_start();
    require_once("connection.php");
    $itemID = $_GET['itemID'];

    $sql = "UPDATE inventory SET Amount = Amount + 100 Where itemID = '$itemID'";
    $res = $conn->query($sql);

    if ($res == FALSE){
        echo "Error with updating the table: ". $conn->error;
    } else {
        echo "<script>alert('Batch added for the selected Item!'); <script>";
        header("Location: ../FE/inventory.php");
    }
    $conn->close();

?>