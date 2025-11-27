<?php
    session_start();
    if (!(isset($_SESSION['username']) && ($_SESSION['role'] == 'Admin'))) {
      header("Location: ../loginForm.php");
      exit();
    } 
    require '../../BE/connection.php';

    $error = $_GET['error'] ?? '';

    $id = $_GET['AnimalID'];
    $query = "SELECT * FROM animal WHERE AnimalID = '$id'";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();  

    //get data from form
    if (isset($_POST['submit'])) {
        $fields = 0;
        $update_query = "UPDATE animal SET ";
        if(isset($_POST['Name'])){
            $update_query .= "Name = '".$_POST['Name']."' ";
            $fields++;
        }
        if(isset($_POST['Species'])){
            if($fields > 0) $update_query .= ", ";
            $update_query .= "Species = '".$_POST['Species']."' ";
            $fields++;
        }
        if(isset($_POST['Breed'])){
            if($fields > 0) $update_query .= ", ";
            $update_query .= "Breed = '".$_POST['Breed']."' ";
            $fields++;
        }
        if(isset($_POST['Age'])){
            if($fields > 0) $update_query .= ", ";
            $update_query .= "Age = '".$_POST['Age']."' ";
            $fields++;
        }
        if(isset($_POST['Gender'])){
            if($fields > 0) $update_query .= ", ";
            $update_query .= "Sex = '".$_POST['Gender']."' ";
            $fields++;
        }

        if(isset($_POST['Weight'])){
            if($fields > 0) $update_query .= ", ";
            $update_query .= "Weight = '".$_POST['Weight']."' ";
            $fields++;
        }
        if(isset($_POST['Height'])){
            if($fields > 0) $update_query .= ", ";
            $update_query .= "Height = '".$_POST['Height']."' ";
            $fields++;
        }
        if(isset($_FILES['picture'])){
            if($fields > 0) $update_query .= ", ";
            //get image details
            $extension = pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION);
            if (!in_array(strtolower($extension), ['jpg', 'jpeg', 'png'])) {
                echo "Invalid file type. Only JPG, JPEG, and PNG are allowed.";
                exit();
            } else {
                $_FILES['picture']['name'] = uniqid($_POST['Name'], true) . '.' . $extension;
            }

            $image = $_FILES['picture']['name'];
            $target = "../../AnimalImages/".basename($image);
            move_uploaded_file($_FILES['picture']['tmp_name'], $target);
            $update_query .= "Image = '$image' ";
            $fields++;
        }
        $update_query .= " WHERE AnimalID = '$id'";
        //query
        $update_result = $conn->query($update_query);
        if ($update_result){
                header("Location: AnimalManagement.php?success=Animal+updated+successfully.+AnimalID:$id");
            exit(); 
        }
        else{
            echo "<script>alert('Error: $conn->error')</scripts>";
            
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
                    <span class="header">Update Animal Details</span>
                </div>
                
                <div class="user-menu">
                    <div class="user-info">
                        <div class="user-avatar"><?php echo "<p>" . strtoupper($_SESSION['name'])[0] . strtoupper($_SESSION['surname'])[0] . "</p>"; ?></div>
                        <div class="user-details">
                            <div class="user-name"><?= "<p> {$_SESSION['name']} {$_SESSION['surname']} </p>" ?> <?php echo "<p> {$_SESSION['username']} </p>"; ?></div>
                            <div class="user-role"><?php echo "<p> {$_SESSION['role']} </p>"; ?></div>
                        </div>
                    </div>
                    <a href = "../../BE/logout.php">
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
                <form action = "updateAnimal.php?AnimalID=<?php echo $row['AnimalID']; ?>" method = "post" enctype="multipart/form-data" class="login-form">
                    <h2>Animal Information</h2>
                <!-- Animal Information -->
                <fieldset>
                    <table>
                        <tr>
                            <td><label for="animal-id">Animal ID (Auto-generated)</label></td>
                            <td><input class ="elements" type = "text" id = "AnimalID" name = "AnimalID" disabled value ="<?php echo $row['AnimalID'];?>"></td>
                        </tr>

                        <tr>
                            <td><label for="Name">Animal Name</label></td>
                            <td><input class="elements" type = "text" id = "Name" name = "Name" value ="<?php echo $row['Name'];?>"></td>
                        </tr>

                        <tr>
                            <td><label for="Species">Species</label></td>
                            <td>
                                <select class="elements" id="species" name="Species" value ="<?php echo $row['Species'];?>" >
                                    <?php 
                                        echo "<option value=\"{$row['Species']}\">{$row['Species']}</option>";
                                    ?>
                                    <option value="Dog">Dog</option>
                                    <option value="Cat">Cat</option>
                                    <option value="Other">Other</option>
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <td><label for="Breed">Breed</label></td>
                            <td><input class="elements" type="text" id="breed" name="Breed" value = "<?php echo $row['Breed'];?>"></td>
                        </tr>

                        <tr>
                            <td><label for="Age">Age (Years)</label></td>
                            <td> <input class ="elements" type = "text" id = "Age" name = "Age" min = "0" value = "<?php echo $row['Age'];?>"></td>
                        </tr>

                        <tr>
                            <td> <!-- <form action="updateAnimal.php?AnimalID=<?php echo $row['AnimalID']; ?>" method="post"> -->
                            <label for="Gender">Gender</label></td>
                            <td><select class="elements" id="gender" name="Gender">
                                <option value="male" <?php if($row['Sex'] == 'male') echo 'selected'; ?>>male</option>
                                <option value="female" <?php if($row['Sex'] == 'female') echo 'selected'; ?>>female</option>
                                <option value="unknown" <?php if($row['Sex'] == 'unknown') echo 'selected'; ?>>unknown</option>
                            </select></td>
                        </tr>

                        <tr>
                            <td> <label for="Weight">Weight (kg)</label></td>
                            <td> <input class="elements" type="number" id="weight" name="Weight" step="0.1" min="0" value = "<?php echo $row['Weight'];?>"></td>
                        </tr>

                        <tr>
                            <td><label for="Height">Height (cm)</label></td>
                            <td> <input class="elements" type="number" id="height" name="Height" step="0.1" min="0" value = "<?php echo $row['Height'];?>"></td>
                        </tr>

                        <tr>
                            <td><label for="icture">Upload Picture (jpeg, jpg, png)</label></td>
                            <td><input class="elements" type="file" id="picture" name="picture" accept="image/png, image/jpeg, image/jpg"></td>
                        </tr>

                           <tr>
                            <td><button name = "submit" type="submit" class="login-btn">Update Animal</button></td>
                            <td><button name = "reset" type="reset" class="login-btn">Reset Form</button></td>
                        </tr>
                    </table>
                    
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