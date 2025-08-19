<?php
    include 'connection.php';

    $firstName = $_POST['name'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $password = $_POST['password'];
    $hashPassword = password_hash($password, PASSWORD_DEFAULT);

    $initial = substr($surname, 0, 1);
    $randNum = rand(1000, 9999);
    $currentYear = date('y');
    $clientID = $initial . $currentYear . $randNum;

    $sql = "SELECT * FROM client";
    $insertSql = "INSERT INTO client VALUES ('$clientID', '$firstName', '$surname', '$hashPassword', '$email', '$number')";

    $result = $conn->query($sql);
    if ($result->num_rows == 0) {
        $result = $conn->query($insertSql);
    } else {
        while ($row = $result->fetch_assoc()) {
            if ($row['ClientID'] == $clientID) {
                echo "<script>alert('Email already exists.');</script>";
                header("Location: ../HTML/signUpForm.html");
                exit();
            } else if ($row['ClientID'] == $clientID) {
                $randNum = rand(1000, 9999);
                $username = $initial . $currentYear . $randNum;
            } else {
                $result = $conn->query($insertSql);
                break;
            }
        }
    }
    if ($result === TRUE) {
        echo "<script>alert('Registration successful.');</script>";
        header("Location: ../HTML/loginForm.html");
        exit();
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
        header("Location: ../HTML/signUpForm.html");
        exit();
    }
    $conn->close();
?>