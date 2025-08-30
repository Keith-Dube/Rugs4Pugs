<?php
    include 'connection.php';
    session_start();

    $username = $_POST['username'];     //login with id or email
    $password = $_POST['password'];
    $action = $_GET['action'];

    $sql = "SELECT * FROM user WHERE UserID = '$username' OR email = '$username'";

    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            session_start();
            // Munashe: Added user logs
            $logsql = "INSERT INTO userlogs (UserID, Timestamp)
                       VALUES ('{$row['UserID']}', NOW())";
            $conn->query($logsql);

            $_SESSION['username'] = $row['UserID'];
            $_SESSION['role'] = $row['Role'];
            $_SESSION['name'] = $row['Name'];
            $_SESSION['surname'] = $row['Surname'];
            switch ($row['Role']) {
                case 'Admin':
                    header("Location: AdminIndex.php");
                    echo "<script>alert('Login successful.');</script>";
                    exit();
                    break;
                case 'Volunteer':
                    echo "<script>alert('Login successful.');</script>";
                    exit();
                    break;
                case 'Veterinarian':
                    echo "<script>alert('Login successful.');</script>";
                    exit();
                    break;
                case 'Client':
                    // For flow of events:
                   // header("Location: ../HTML/index (logged in).php");
                    switch ($action) {
                        case 'a':
                            // Adopt
                            break;
                        case 'd':
                            // Donate
                            header("Location: FundRaising.php");
                            break;
                        default:
                            // Log in to dash board
                            header("Location: ../HTML/index (logged in).php");
                            break;
                    }
                    // echo "<script>alert('Login successful.');</script>";
                    // For testing purposes only
                    // header("Location: Fundraising.php");
                    exit();
                    break;
            }
        } else {
            header("Location: ../HTML/loginForm.php?action=$action&error=Incorrect+password");
            exit();
        }
    } else {
        header("Location: ../HTML/loginForm.php?action=$action&error=Username+or+email+does+not+exist");
        exit();
    }
    $conn->close();
?>