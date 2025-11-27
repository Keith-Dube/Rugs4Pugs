<?php
    session_start();
    if (!(isset($_SESSION['username']) && ($_SESSION['role'] == 'Admin'))) {
      header("Location: ../loginForm.php");
      exit();
    } 
    require '../../BE/connection.php';

    $error = $_GET['error'] ?? '';

        //get data from form
    if (isset($_POST['submit'])) {
        $name = $_POST['animal-name'];
        $species = $_POST['species'];
        $breed = $_POST['breed'];
        $sex = $_POST['gender'];
        $weight = $_POST['weight'];
        $height = $_POST['height'];
        $age = $_POST['age'];
        $yr = date('y');

        $extension = pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION);
        if (!in_array(strtolower($extension), ['jpg', 'jpeg', 'png'])) {
            echo "Invalid file type. Only JPG, JPEG, and PNG are allowed.";
            exit();
        } else {
            $_FILES['picture']['name'] = uniqid($_POST['animal-name'], true) . '.' . $extension;
        }

        $image = $_FILES['picture']['name'];
        $target = "../../AnimalImages/".basename($image);
        move_uploaded_file($_FILES['picture']['tmp_name'], $target);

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
        $insert = "INSERT INTO animal VALUES ('$theID', '$name', '$species', '$sex','No','No','No',$age, '$image', '$breed',  $weight, FALSE, $height, FALSE, '')";
        $result = $conn->query($insert);
        if (!$result){
            echo "animal could not be added . <br>Error: {$conn->error}";
        }
        else{
            echo "animal record succesfully added.<br>Animal id: {$theID}";
            header("Location:AdminIndex.php");
        }
    }
    $conn->close();
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>R4P | Register Animal</title>
         <link rel="stylesheet" href="../../CSS/reg.css"> 
         <link rel="icon" href="../../Images/White Logo.PNG" type="image/x-icon">
    </head>
    <body>
        <!-- Sidebar Navigation -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <img src="../../Images/Orange Logo.PNG" alt="SPCA Logo" class ="logo-img">
                </div>
                <div class="sidebar-brand">Rugs For Pugs <?php echo "<p>{$_SESSION['role']}</p>"; ?></div>
            </div>
        <ul class="sidebar-nav"> <!--start of nav-->
            <li class="nav-item">
                <a href="AdminIndex.php" class="nav-link">
                    <div class="nav-icon">
                        <img src="../../Images/dash-chart-simple-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
        <li class="nav-item">
            <a href="AnimalManagement.php" class="nav-link">
                <div class="nav-icon">
                    <img src="../../Images/dash-paw-solid-full.svg" class ="dash-icon-img">
                </div>
                <span class="nav-text">Animal Management</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="kennelManagement.php" class="nav-link">
                <div class="nav-icon">
                    <img src="../../Images/home.png" class ="dash-icon-img">
                </div>
                <span class="nav-text">Kennel Management</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="AdoptionManagement.php" class="nav-link">
                <div class="nav-icon">
                    <img src="../../Images/stork.png" class ="dash-icon-img">
                </div>
                <span class="nav-text">Adoption Management</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="../medicalRecords.php" class="nav-link">
                <div class="nav-icon">
                    <img src="../../Images/dash-kit-medical-solid-full.svg" class ="dash-icon-img">
                </div>
                <span class="nav-text">Medical Records</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="../inventory.php" class="nav-link">
                <div class="nav-icon">
                    <img src="../../Images/inventory.png" class ="dash-icon-img">
                </div>
                <span class="nav-text">Inventory</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="../CrueltyReportingDash.php" class="nav-link">
                <div class="nav-icon">
                    <img src="../../Images/dash-triangle-exclamation-solid-full.svg" class ="dash-icon-img">
                </div>
                <span class="nav-text">Cruelty Reports</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="viewDonations.php" class="nav-link">
                <div class="nav-icon">
                    <img src="../../Images/dash-hand-holding-dollar-solid-full.svg" class ="dash-icon-img">
                </div>
                <span class="nav-text">Donations & Sponsors</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="userManagement.php" class="nav-link">
                <div class="nav-icon">
                    <img src="../../Images/dash-users-solid-full.svg" class ="dash-icon-img">
                </div>
                <span class="nav-text">User Management</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="reports.php" class="nav-link">
                <div class="nav-icon">
                    <img src="../../Images/dash-chart-pie-solid-full.svg" class ="dash-icon-img">
                </div>
                <span class="nav-text">Reports & Analytics</span>
            </a>
        </li>           
        </ul> <!--end of nav-->
            
        <button class="toggle-sidebar">
            <img src="../../Images/circle-chevron-left-solid-full.svg" alt="exit" class="toggle-icon">
        </button>
        </div>

        <!-- Top Header -->
        <main class="main-content">
            <div class="top-header">
                <div class="page-header">
                    <span class="header">Register Animal</span>
                </div>
                
                <div class="user-menu">
                    <div class="user-info">
                        <div class="user-avatar"><?php echo "<p>" . strtoupper($_SESSION['name'])[0] . strtoupper($_SESSION['surname'])[0] . "</p>"; ?></div>
                        <div class="user-details">
                            <div class="user-name"><?= "<p> {$_SESSION['name']} {$_SESSION['surname']} </p>" ?> <?php echo "<p> {$_SESSION['username']} </p>"; ?></div>
                            <div class="user-role"><?php echo "<p> {$_SESSION['role']} </p>"; ?></div>
                        </div>
                    </div>
                    <a href = "../BE/logout.php">
                    <button class="logout-btn" onclick = "return confirm('Are you sure you want to logout?');">
                        <img src="../../Images/right-from-bracket-solid-full.svg" alt="exit" class="exit-icon"/>
                    </button>
                    </a>
                </div>
            </div>

        <!-- Dashboard Content -->
            <section class="dashboard-content">

                <section class="login-section">
                    <div class="login-container">
                        <img href="../../Images/Logo No Background.png">
                        <form action = 'intake.php' method = "post" enctype="multipart/form-data" class="login-form">
                        <h2>Animal Information</h2>
                        <!-- Animal Information -->
                        <fieldset>
                            
                            <div class="grid">
                                <table>
                                    <tr>
                                        <td><label for="animal-name">Animal Name (Optional)</label></td>
                                        <td><input class="elements" type="text" id="animal-name" name="animal-name" placeholder="e.g., Fido"></td>
                                    </tr>

                                    <tr>
                                        <td><label for="species">Species</label></td>
                                        <td><select class="elements" id="species" name="species">
                                                <option value="">Select Species</option>
                                                <option value="Dog">Dog</option>
                                                <option value="Cat">Cat</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td><label for="breed">Breed</label></td>
                                        <td> <input class="elements" type="text" id="breed" name="breed" placeholder="e.g., Labrador Retriever"></td>
                                    </tr>

                                    <tr>
                                        <td><label for="age">Age (Years)</label></td>
                                        <td><input class="elements" type="number" id="age" name="age" min="0" placeholder="e.g., 2"></td>
                                    </tr>

                                    <tr>
                                        <td> <label for="gender">Gender</label></td>
                                        <td>
                                            <select class="elements" id="gender" name="gender">
                                                <option value="">Select Gender</option>
                                                <option value="male">male</option>
                                                <option value="female">female</option>
                                                <option value="unknown">unknown</option>
                                            </select>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td><label for="weight">Weight (kg)</label></td>
                                        <td> <input class="elements" type="number" id="weight" name="weight" step="0.1" min="0" placeholder="e.g., 15.5"></td>
                                    </tr>

                                    <tr>
                                        <td> <label for="height">Height (cm)</label></td>
                                        <td><input class="elements" type="number" id="height" name="height" step="0.1" min="0" placeholder="e.g., 15.5"></td>
                                    </tr>

                                    <tr>
                                        <td><label for="picture">Upload Picture (jpeg, jpg, png)</label></td>
                                        <td><input class="elements" type="file" id="picture" name="picture" accept="image/png, image/jpeg, image/jpg"></td>
                                    </tr>

                                    <tr>
                                        <td><button type="submit" name = "submit" class="login-btn">Create Animal</button></td>
                                        <td><button type="reset" name="reset" class="login-btn">Clear Form</button></td>
                                    </tr>
                                </table>
                            </div>
                        </fieldset>
                    </form>
                    </div>
                </section>
            </section>
        </main>

    <script>
          document.addEventListener('DOMContentLoaded', function() {
              // Toggle sidebar
              const sidebar = document.querySelector('.sidebar');
              const mainContent = document.querySelector('.main-content');
              const toggleButton = document.querySelector('.toggle-sidebar');
              const toggleIcon = toggleButton.querySelector('.toggle-icon'); // corrected spelling

              toggleButton.addEventListener('click', function() {
                  sidebar.classList.toggle('collapsed');
                  mainContent.classList.toggle('expanded');

                  // Swap the sidebar toggle icon (left arrow)
                  if (sidebar.classList.contains('collapsed')) {
                      toggleIcon.src = "../../Images/circle-chevron-left-solid-full.svg";
                  } else {
                      toggleIcon.src = "../../Images/circle-chevron-left-solid-full.svg";
                  }
              });
          });
        </script>

    </body>
</html>     