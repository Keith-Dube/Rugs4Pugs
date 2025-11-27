<?php
    require_once("connection.php");

    function usernameExists($conn, $username) {
        $sql = "SELECT UserID FROM user WHERE UserID = '$username'";
        $result = $conn->query($sql);
        return $result->num_rows > 0;
    }

    function emailExists($conn, $email) {
        $sql = "SELECT Email FROM user WHERE Email = '$email'";
        $result = $conn->query($sql);
        return $result->num_rows > 0;
    }

    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $surname = $_POST['surname'];
        $email = $_POST['email'];

        if (emailExists($conn, $email)) {
            header("Location: ..\\FE\\Admin\\registerStaff.php?error=Email+already+registered");
            exit();
        }

        $phoneNumber = $_POST['number'];
        $role = $_POST['role'];
        $password = password_hash("RFP123", PASSWORD_DEFAULT); // Default password

        // Generate unique username
        $username = '';
        switch ($role) {
            case 'Admin':
                $username .= 'ADM';
                break;
            case 'Veterinarian':
                $username .= 'VET';
                break;
            case 'Volunteer':
                $username .= 'VOL';
                break;
            default:
                return null; // Invalid role
        }
        do {
            $username .= date('y');
            // Changed by theo
            $id = strval(rand(0, 9999));
            while (strlen($id) < 4) {
                $id = "0" . $id;
            }
            $username .= $id;
        } while (usernameExists($conn, $username));

        $sql = "INSERT INTO user (UserID, Name, Surname, Password, Email, PhoneNumber, Role) 
                VALUES ('$username', '$name', '$surname', '$password', '$email', '$phoneNumber', '$role')";

        // echo "Generated username: $username<br>"; // Debug line
        // echo $sql; // Debug line

        $result = $conn->query($sql);

        if ($result === TRUE) {
            header("Location: ..\\FE\\Admin\\userManagement.php?success=Staff+registered+successfully.+Username:+$username");
            exit();
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    $conn->close();
?>