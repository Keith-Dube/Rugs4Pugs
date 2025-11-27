<?php 
    session_start();
    if (!(isset($_SESSION['username']) && ($_SESSION['role'] == 'Veterinarian'))) {
      header("Location: ../loginForm.php");
      exit();
    } 
    require "../../BE/connection.php";
    if(isset($_POST['submit'])){
        $id = $_GET['TreatmentID'];
        $date = date('Y-m-d H:i:s',strtotime($_POST['date']." ".$_POST['time']));
        $description = $_POST['description'];
        $update = "UPDATE treatment SET Description = '$description', Date = '$date' WHERE TreatmentID = '$id' ";
        $result = $conn->query($update);
        if($result){
            header("Location: ../medicalRecords.php");
        }
        else{
            echo "<script>alert('Record not updated.');</script>";
        }
    }
    
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>R4P | Update Medical Record</title>
  <link rel="stylesheet" href="../../CSS/addTreatment.css">
   <link rel="icon" href="../../Images/White Logo.PNG" type="image/x-icon">
</head>
<body>
    <!-- Sidebar Navigation -->
    <div class="sidebar">
      <div class="sidebar-header">
          <div class="sidebar-logo">
              <img src="../../Images/Orange Logo.PNG" alt="SPCA Logo" class ="logo-img">
          </div>
          <div class="sidebar-brand">R4P <?php echo "<p> {$_SESSION['role']} </p>"; ?></div>
      </div>
            
      <ul class="sidebar-nav"> <!--start of nav-->
        <?php
          if ( $_SESSION['role'] == 'Veterinarian') {
                echo "  <li class=\"nav-item\">
                            <a href=\"../Admin/AnimalManagement.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-paw-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">View Animals</span>
                            </a>
                    </li>";

                echo "  <li class=\"nav-item\">
                        <a href=\"../medicalRecords.php\" class=\"nav-link active\">
                            <div class=\"nav-icon\">
                                <img src=\"../../Images/dash-kit-medical-solid-full.svg\" class =\"dash-icon-img\">
                            </div>
                            <span class=\"nav-text\">Medical Records</span>
                        </a>";
                echo "  <li>
                            <a href='../inventory.php' class=\"nav-link\"> 
                                <div class=\"nav-icon\">
                                        <img src=\"../../Images/inventory.png\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Inventory</span>
                            </a>
                        </li>";
                echo "  <li>
                        <a href='../CrueltyReportingDash.php' class=\"nav-link\">
                            <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-triangle-exclamation-solid-full.svg\" class =\"dash-icon-img\">
                            </div>
                            <span class=\"nav-text\">Cruelty Reports</span>
                        </a>
                    </li>";
            }
        ?>
      </ul> <!--end of nav-->
                
      <button class="toggle-sidebar">
          <img src="../../Images/circle-chevron-left-solid-full.svg" alt="exit" class="toggle-icon">
      </button>
    </div>

     <main class="main-content">
        <div class="top-header">
                <div class="page-header">
                    <span class="header">Update Medical Record</span>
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
        <div>
            <section id="animal-intake">
                
                <form action = "updateTreatment.php?TreatmentID=<?php echo $_GET['TreatmentID']; ?>" method = "post">
                    <!-- Animal Information -->
                    <fieldset>
                        <legend>Treatment Details</legend>
                        <div class="grid">
                            <div>
                                <?php 
                                    $treatment = $_GET['TreatmentID'];
                                    $query = "SELECT * FROM treatment WHERE TreatmentID = '$treatment'";
                                    $res = $conn->query($query);
                                    if(!$res){

                                    }
                                    $row = $res->fetch_assoc();
                                ?>
                                <label for="animal_id">Animal ID</label>
                                <?php echo "<input type = \"text\" name =\"animal_id\" value = \"{$row['AnimalID']}\"disabled>"; ?>
                            </div>
                            <div>
                                <label for="description">Description</label>
                                <textarea name ="description"><?php echo $row['Description']; ?></textarea>
                            </div>
                            <div>
                                <label for="date">Date</label>
                                <input type="date" id="animal-name" name="date" value="<?=Date('Y-m-d', strtotime($row['Date']));?>" required>
                            </div>
                            <div>
                                <label for="time">Time</label>
                                <input type="time" id="animal-name" name="time" value="<?=Date('h:i:s', strtotime($row['Date']));?>" required>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Buttons -->
                    <div class="form-actions">
                        <button type="submit" class="form-btn" name = 'submit'>Update Treatment</button>
                        <button type="reset" class="form-btn">Reset Form</button>
                    </div>
                </form>
            </section>
        </div>
    </main>

 

  
 
</body>
