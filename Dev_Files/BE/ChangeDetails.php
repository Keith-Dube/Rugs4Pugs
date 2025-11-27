<?php

    session_start();
    if (!(isset($_SESSION['username']) && $_SESSION['role'] == 'Client')) {
        header("Location: ../FE/index.php");
        exit();
    }

    include 'connection.php';
    $userID = $_GET['id'];

    if(isset($_POST['changeDetails'])) {
        $name = $_POST['firstname'];
        $surname = $_POST['lastname'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $sql = "UPDATE user SET Name = '$name',
                Surname = '$surname',
                PhoneNumber = '$phone',
                email = '$email'
                WHERE UserID = '$userID'";
        $result = $conn->query($sql);
        if ($result) {
            header("Location: ../FE/Client/Profile.php?success=Details+changed+successfully");
            $_SESSION['name'] = $name;
            $_SESSION['surname'] = $surname;
            exit();
        } else {
            header("Location: ../FE/Client/Profile.php?error=Details+were+not+changed");
            exit();
        }
    } else if (isset($_POST['changePassword'])) {
        if ($_POST['newpassword'] == $_POST['confirmpassword']) {
            $newPassword = password_hash($_POST['newpassword'], PASSWORD_DEFAULT);
            $sql = "UPDATE user SET Password = '$newPassword' WHERE UserID = '$userID'";
            $result = $conn->query($sql);
            if ($result) {
                header("Location: ../FE/Client/Profile.php?success=Password+changed+successfully");
                exit();
            } else {
                header("Location: ../FE/Client/Profile.php?error=Password+was+not+changed");
                exit();
            }
        }
    }

?>