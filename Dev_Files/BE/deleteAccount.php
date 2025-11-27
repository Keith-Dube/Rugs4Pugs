<?php

    session_start();
    if (!(isset($_SESSION['username']) && $_SESSION['role'] == 'Client')) {
        header("Location: ../FE/index.php");
        exit();
    }

    include 'connection.php';
    $userID = $_GET['id'];

    $sql = "UPDATE user SET Deleted = '1' WHERE UserId = '$userID'";
    $update = $conn->query($sql);

    if ($update) {
        session_unset();
        session_destroy();
        header("Location: ../FE/index.php");
        exit();
    }
    $conn->close();

?>