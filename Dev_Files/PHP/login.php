<?php
    include 'connection.php';

    $username = $_POST['username'];
    $password = $_POST['password'];

    switch (substr($username, 0, 3)) {
        case 'ADM' :
            $role = 'admin';
            $sql = "SELECT * FROM adminstaff WHERE AdminID = '$username'";
        case 'VOL':
            $role = 'volunteer';
            $sql = "SELECT * FROM volunteers WHERE VolunteerID = '$username'";
        case 'VET':
            $role = 'veterinarian';
            $sql = "SELECT * FROM veterinarian WHERE VetID = '$username'";
        default
            $role = 'client';
            $sql = "SELECT * FROM client WHERE ClientID = '$username'";
    }

    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['Password'])) {
            session_start();
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;
            switch ($role) {
                case 'admin':
                    header("Location: AdminIndex.html");
                    echo "<script>alert('Login successful.');</script>";
                    exit();
                    break;
                case 'volunteer':
                    echo "<script>alert('Login successful.');</script>";
                    exit();
                    break;
                case 'veterinarian':
                    echo "<script>alert('Login successful.');</script>";
                    exit();
                    break;
                case 'client':
                    // header("Location: clientDashboard.php");
                    echo "<script>alert('Login successful.');</script>";
                    exit();
                    break;
            }
        } else {
            // header("Location: ../HTML/loginForm.html");
            echo "<script>alert('Incorrect password.');</script>";
            exit();
        }
    } else {
        // header("Location: ../HTML/loginForm.html");
        echo "<script>alert('Username does not exist.');</script>";
        exit();
    }
    $conn->close();
?>