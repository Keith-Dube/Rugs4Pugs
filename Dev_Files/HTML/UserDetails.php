<?php
    session_start();
    if (!(isset($_SESSION['username']))) {
        header("Location: ../HTML/loginForm.php");
        exit();
    }
    include '../PHP/connection.php';

    $sql = "SELECT * FROM user WHERE UserID = '".$_SESSION['username']."'";

    $result = $conn->query($sql);
    if ($result) {
        $row = $result->fetch_assoc();
    }

    if (isset($_POST['update'])) {
        $name = $_POST['name'];
        $surname = $_POST['surname'];
        $number = $_POST['number'];
        $email = $_POST['email'];


        $update_sql = "UPDATE user SET Name='$name', 
                                       Surname='$surname', 
                                       PhoneNumber='$number', 
                                       email='$email' 
                                       WHERE UserID='".$_SESSION['username']."'";
        
        if ($conn->query($update_sql) === TRUE) {
            $_SESSION['name'] = $name;
            $_SESSION['surname'] = $surname;
            header("Location: index (logged in).php");
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/Signup.css">
    <title>User Details</title>
</head>
<body>
    <section class="login-section">
        <div class="login-container">
            <form action="UserDetails.php" method="post" class="login-form">
                <h2>Edit Details</h2>
                <br><hr><br>
                <table>
                <tr><td class="label">Username</td> <td><input class="elements" type="text" placeholder="Username" name="username" value="<?=$_SESSION['username']?>" disabled></td></tr>
                <tr><td class="label">First Name</td> <td><input class="elements" type="text" placeholder="First Name" name="name" value="<?=$row['Name']?>" required></td></tr>
                <tr><td class="label">Surname</td> <td><input class="elements" type="text" placeholder="Surname" name="surname" value="<?=$row['Surname']?>" required></td></tr>
                <tr><td class="label">Phone Number</td> <td><input class="elements" type="text" placeholder="Phone Number" name="number" value="<?=$row['PhoneNumber']?>" required></td></tr>
                <tr><td class="label">Email</td> <td><input class="elements" type="email" placeholder="Email" name="email" value="<?=$row['email']?>" required></td></tr>
                </table>
                <br><hr><br>
                <input type="submit" name="update" value="Update" class="login-btn">
                <input type="reset" value="Reset" class="login-btn">
                <!-- <?=print_r($row);?> -->
            </form>
        </div>
    </section>
</body>
</html>