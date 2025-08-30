<?php 
    session_start();
    if (!(isset($_SESSION['username']) && $_SESSION['role'] == 'Admin')) {
        header("Location: ../HTML/loginForm.php");
        exit();
    } 
    include '../PHP/connection.php';
    
    //get data from form
    $name = $_POST['animal-name'];
    $species = $_POST['species'];
    $breed = $_POST['breed'];
    $sex = $_POST['gender'];
    $weight = $_POST['weight'];
    $height = $_POST['height'];
    // $m_cleared = $_POST[''];        //N/A
    // $vaccinated = $_POST[''];        //N/A
    // $sterilised = $_POST[''];         //N/A
    //$kennel = $_POST[''];                //N/A
    $age = $_POST['age'];
    //$picture = $_POST[''];               //N/A
    $yr = date('y');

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
    $query = "SELECT AnimalID FROM animal";
    $res = $conn->query($query);
    $animals = array();
    while($row = $res->fetch_assoc()){
        array_push($animals,$row['AnimalID']);
    }

    while(in_array($theID,$animals)){
        $id = strval(rand(0, 9999));
        while (strlen($id) < 4) {
            $id = "0" . $id;
        }
        $theID = $theID.$yr.$id;
    }

    //query
    $insert = "INSERT INTO animal VALUES ('$theID', '$name', '$species', '$sex','No','No','No',$age,'N/A', '$breed',  $weight, FALSE,$height, FALSE)";
    $result = $conn->query($insert);
    if (!$result){
        echo "animal could not be added";
    }
    else{
        echo "animal record succesfully added.<br>Animal id: {$theID}";
        header("Location:AdminIndex.php");
    }
    $conn->close();
?>


<!-- Add an animal -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SPCA Animal Management</title>
  <link rel="stylesheet" href="../CSS/AnimalManagement.css">
</head>
<body>

  <!-- Sidebar Navigation -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <h2>Rug4Pugs</h2>
      <img src="../Images/Logo No Background.png" alt="Logo">
    </div>
    <nav>
      <ul>
        <li><a href="AdminIndex.php" class="active"> Dashboard</a></li>
        <li><a href="../HTML/AnimalManagement.php"> Animal Management</a></li>
        <li><a href="#"> Medical Records</a></li>
        <li><a href="#"> Cruelty Reports</a></li>
        <li><a href="#"> Donations & Sponsors</a></li>
        <li><a href="userManagement.php"> User/Role Management</a></li>
        <li><a href="#"> Reports & Analytics</a></li>
      </ul>
    </nav>
    <div class="current-user">
        <div><img src="../Images/profile.jpg" alt="User-img"></div>
        <div><p><?= "{$_SESSION['name']} {$_SESSION['surname']}" ?></p>
            <p><?php echo "{$_SESSION['username']}"; ?></p>
        </div>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main">
    <section class="admin-header">
        <div>
            <header class="header">
                <h1>Register Animal</h1>
            </header>
        </div>
    </section>
    <div>
        <section id="animal-intake">
            <h2>Animal Intake & Registration</h2>
            <p>Use this form to register new stray, rescued, or surrendered animals.</p>
            <form action = 'intake.php' method = "post">
                <!-- Animal Information -->
                <fieldset>
                    <legend>Animal Information</legend>
                    <div class="grid">
                        <div>
                            <label for="animal-name">Animal Name (Optional)</label>
                            <input type="text" id="animal-name" name="animal-name" placeholder="e.g., Fido">
                        </div>
                        <div>
                            <label for="species">Species</label>
                            <select id="species" name="species">
                                <option value="">Select Species</option>
                                <option value="dog">Dog</option>
                                <option value="cat">Cat</option>
                                <option value="bird">Bird</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label for="breed">Breed</label>
                            <input type="text" id="breed" name="breed" placeholder="e.g., Labrador Retriever">
                        </div>
                        <div>
                            <label for="age">Age (Years)</label>
                            <input type="number" id="age" name="age" min="0" placeholder="e.g., 2">
                        </div>
                        <div>
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender">
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="unknown">Unknown</option>
                            </select>
                        </div>
                        <div>
                            <label for="weight">Weight (kg)</label>
                            <input type="number" id="weight" name="weight" step="0.1" min="0" placeholder="e.g., 15.5">
                        </div>
                        <div>
                            <label for="height">Height (cm)</label>
                            <input type="number" id="height" name="height" step="0.1" min="0" placeholder="e.g., 15.5">
                        </div>
                    </div>
                </fieldset>

                <!-- Buttons -->
                <div class="form-actions">
                    <button type="submit" class="btn success">Create Animal</button>
                    <button type="reset" class="btn danger">Clear Form</button>
                </div>
            </form>
        </section>
    </div>
</body>
