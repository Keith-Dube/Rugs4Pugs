<?php
    require_once("connection.php");
    session_start();

    $username = htmlspecialchars($_POST['username']);     //login with id or email
    $password = $_POST['password'];
    $action = $_GET['action'];

    $sql = "SELECT * FROM user WHERE (UserID = '$username' OR email = '$username')";

    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['Deleted'] == 1) {
            header("Location: ../FE/loginForm.php?error=This+account+was+deleted&errorClass=signIn");
            exit();
        }
        if (password_verify($password, $row['password'])) {
            session_start();
            // Munashe: Added user logs
            $logsql = "INSERT INTO userlogs (UserID, Timestamp)
                       VALUES ('{$row['UserID']}', NOW())";
            $conn->query($logsql);
            $get_log = "SELECT LogID FROM userlogs ORDER BY LogID DESC limit 1";
            $_SESSION['log_id'] = $conn->query($get_log)->fetch_assoc()['LogID'];
            
            $_SESSION['username'] = $row['UserID'];
            $_SESSION['role'] = $row['Role'];
            $_SESSION['name'] = $row['Name'];
            $_SESSION['surname'] = $row['Surname'];
            switch ($row['Role']) {
                case 'Admin':
                    header("Location: ../FE/Admin/AdminIndex.php");
                    exit();
                    break;
                case 'Volunteer':
                    header("Location: ../FE/Volunteer/VolunteerLanding.php");
                    exit();
                    break;
                case 'Veterinarian':
                    header("Location: ../FE/medicalRecords.php"); //Kyle: added for vets
                    exit();
                    break;
                case 'Client':
                    // For flow of events:
                    switch ($action) {
                        case 'a':
                            // Adopt
                            header("Location: ../FE/Client/Adoptions.php");
                            break;
                        case 'd':
                            // Donate
                            header("Location: ../FE/Client/Donations.php");
                            break;
                        default:
                            // Log in to dash board
                            header("Location: ../FE/Client/Post-LogIn.php");
                            break;
                    }
                    exit();
                    break;
            }
        } else {
            header("Location: ../FE/loginForm.php?action=$action&error=Incorrect+password&errorClass=signIn");
            exit();
        }
    } else {
        header("Location: ../FE/loginForm.php?action=$action&error=Username+or+email+does+not+exist&errorClass=signIn");
        exit();
    }
    $conn->close();
?>