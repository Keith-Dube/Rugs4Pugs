<?php
    require_once("connection.php");

    $firstName = $_POST['name'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $password = $_POST['password'];
    $role = "Client";               //added by Theo

    // Confirm password check
    if ($password !== $_POST['confirm_password']) {
        // echo "<script>alert('Passwords do not match.');</script>";
        header("Location: ../FE/loginForm.php?error=Passwords+do+not+match&errorClass=signUp");
        exit();
    } else {
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);
    }

    //Theo edited this part 
    $sql = "SELECT * FROM user";
    $res1 = $conn->query($sql);
    $clients = array();
    while($row = $res1->fetch_assoc()){
        array_push($clients,$row['UserID']);
    }
    //$randNum = rand(1000, 9999);
    $currentYear = date('y');
    $initial = substr($surname, 0, 1);
    //$clientID = $initial . $currentYear . $randNum;
    do{
        $randNum = strval(rand(0, 9999));
        while (strlen($randNum) < 4) {
            $randNum = "0".$randNum;
        }
        $clientID = "CL".$initial.$currentYear.$randNum;
    }
    while(in_array($clientID,$clients));

    //Theo section ends here

    //$sql = "SELECT * FROM user ";             //Query changed at top
    $insertSql = "INSERT INTO user VALUES ('$clientID', '$firstName', '$surname', '$hashPassword', '$email', '$number', '$role', 0)";
    $result = $conn->query($sql);
    if ($result->num_rows == 0) {
        $result = $conn->query($insertSql);
    } 
    else {
        while ($row = $result->fetch_assoc()) {
            if ($row['email'] == $email) {               //checking for duplicate email Theo changed it from client ID
                echo "<script>alert('Email already registered.');</script>";
                header("Location: ../FE/loginForm.php?error=Email+already+registered&errorClass=signUp");
                exit();
            }
            //Theo removed this part coz he already dealt with duplicates
            /*else if ($row['ClientID'] == $clientID) {
                $randNum = rand(1000, 9999);
                $username = $initial . $currentYear . $randNum;
            } */
        }
        //This should be done outside the while loop so that it can check all ID's, not just the first one
        $result = $conn->query($insertSql);
        if ($result === TRUE) {
            // echo "<script>alert('Registration successful.');</script>";
            header("Location: ../FE/loginForm.php?signup=Account+created+successfully");
            exit();
        } else {
            echo "Error: " . $conn->error . "";
            // header("Location: ../FE/loginForm.php");
            exit();
        }
    }
    $conn->close();
?>