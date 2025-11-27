<?php 
 require_once('connection.php');  
 $id = $_GET['ReportID'];
 $status = $_POST['status'];
 $sql = "UPDATE crueltyreport SET Status = '$status' WHERE ReportID = $id";
 $result = $conn->query($sql);
if ($result){
    header("Location: ../FE/CrueltyReportingDash.php");
}
else{
    echo "<script>alert('Status update failed. Retry')</scripts>";
    header("Location: ../FE/CrueltyReportingDash.php");
}
$conn->close();
?>