<?php
    include 'connection.php';

    $firstName = $_POST['name'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $password = $_POST['password'];
    $role = "Client";               //added by Theo
    $hashPassword = password_hash($password, PASSWORD_DEFAULT);

    //Theo edited this part 
    $sql = "SELECT * FROM user WHERE Role = 'Client'";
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
    $insertSql = "INSERT INTO user VALUES ('$clientID', '$firstName', '$surname', '$hashPassword', '$email', '$number', '$role')";
    $result = $conn->query($sql);
    if ($result->num_rows == 0) {
        $result = $conn->query($insertSql);
    } 
    else {
        while ($row = $result->fetch_assoc()) {
            if ($row['email'] == $email) {               //checking for duplicate email Theo changed it from client ID
                echo "<script>alert('Email already exists.');</script>";
                header("Location: ../HTML/signUpForm.html");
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
            echo "<script>alert('Registration successful.');</script>";
            header("Location: ../HTML/loginForm.php");
            exit();
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
            header("Location: ../HTML/signUpForm.html");
            exit();
        }
    }
    $conn->close();
?>