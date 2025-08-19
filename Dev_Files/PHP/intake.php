<?php 
    require 'connection.php';
    //get data from form
    $name = $_POST['animal-name'];
    $species = $_POST['species'];
    $breed = $_POST['breed'];
    $sex = $_POST['gender'];
    $weight = $_POST['weight'];
    // $m_cleared = $_POST[''];        //N/A
    // $vaccinated = $_POST[''];        //N/A
    // $sterilised = $_POST[''];         //N/A
    //$kennel = $_POST[''];                //N/A
    $age = $_POST['age'];
    //$picture = $_POST[''];               //N/A
    $yr = substr(strval(date('Y')),2,2);

    //create animal ID 
    // Generate a random 4-digit ID
    $id = strval(rand(0, 9999));
    while (strlen($id) < 4) {
        $id = "0" . $id;
    }
    // Determine theID prefix based on the argument
    switch (strtolower($species)) {
        case "dog":
            $theID = "DOG";
            break;
        case "cat":
            $theID = "CAT";
            break;
        case "bird":
            $theID = "BRD";
            break;
        default:
            $theID = "ANM";
            break;
    }

    $theID = $theID.$yr.$id;

    //validate ID
    //change to read from db
    $animals = array();
    $reader = file("animal.txt");
    foreach($reader as $an){
        array_push($animals,$an);
    }
    while(in_array($theID,$animals)){
        $id = strval(rand(0, 9999));
        while (strlen($id) < 4) {
            $id = "0" . $id;
        }
        $theID = $theID.$yr.$id;
    }

    //query
    $insert = "INSERT INTO animal VALUES ('$theID', '$name', '$species', '$sex','No','No','No',NULL,$age,'N/A', '$breed',  $weight, FALSE)";
    $result = $conn->query($insert);
    if (!$result){
        echo "animal could not be added";
    }
    else{
        echo "animal record succesfully added.<br>Animal id: {$theID}";
        //write ID to file
        $file = fopen("animal.txt","a");
        fwrite($file,$theID."\n");
        fclose($file);
        header("Location:../HTML/AdminIndex.html");
    }


    $conn->close();


?>