<?php
    require_once("connection.php");
    session_start();
    $log = $_SESSION['log_id'];
    $update = "UPDATE userlogs SET sessionEnd = now() WHERE LogID = $log";
    $conn->query($update);

    session_unset();
    session_destroy();

    header("Location: ../FE/index.php");
    exit;
    $conn->close();

?>