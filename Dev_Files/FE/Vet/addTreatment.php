<?php 
    session_start();
    if (!(isset($_SESSION['username']) && ($_SESSION['role'] == 'Veterinarian'))) {
      header("Location: ../loginForm.php");
      exit();
    } 
    require "../../BE/connection.php";
    if(isset($_POST['submit'])){
        $animal = $_POST['animal_id'];
        $vet = $_SESSION['username'];
        $date = date('Y-m-d H:i:s',strtotime($_POST['date']." ".$_POST['time']));
        $description = $_POST['description'];
        $insert = "INSERT INTO treatment (`UserID(Veterinarian)`, AnimalID, Date, Description) 
        VALUES ('$vet','$animal','$date','$description')";
        $result = $conn->query($insert);
        if($result){ 
            if (isset($_POST['sterilize'])){
                $insert1 = "UPDATE animal SET Sterilised = 'Yes' WHERE AnimalID = '$animal'";
                $res1 = $conn->query($insert1);
                if(!$res1){
                    echo "<script>alert('Animal could not be vaccinated');</script>";
                }
            }
            if (isset($_POST['vaccinate'])){
                $insert2 = "UPDATE animal SET Vaccinated = 'Yes' WHERE AnimalID = '$animal'";
                $res2 = $conn->query($insert2);
                if(!$res2){
                    echo "<script>alert('Animal could not be vaccinated');</script>";
                }
            }
            // Reduce inventory count
            if (isset($_POST['med'])){
                $item =  $_POST['med'];
                $amount = $_POST['amount'];
                $update = "UPDATE inventory SET Amount = Amount - $amount  WHERE itemID = $item";
                $uResult = $conn->query($update);
                if ($uResult == FALSE){
                    echo "<script>alert('Error updating medication amount. Please try again later.');</script>";                            
                }
                else{
                    header("Location: ../medicalRecords.php");
                }
            }     
        }
        else{
            echo "<script>alert('Treatment could not be added');</script>";
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>R4P | Add Medical Record</title>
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
          <div class="sidebar-brand">Rugs For Pugs <?php echo "<p>{$_SESSION['role']}</p>"; ?></div>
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

  <!-- Main Content -->
   
  <main class="main-content">
      <div class="top-header">
          <div class="page-header">
              <span class="header">Add Medical Record</span>
          </div>
          
          <div class="user-menu">
              <div class="user-info">
                    <div class="user-avatar"><?php echo "<p>" . strtoupper($_SESSION['name'])[0] . strtoupper($_SESSION['surname'])[0] . "</p>"; ?></div>
                  <div class="user-details">
                      <div class="user-name"><?= "<p> {$_SESSION['name']} {$_SESSION['surname']} </p>" ?> <?php echo "<p> {$_SESSION['username']} </p>"; ?></div>
                      <div class="user-role"><?php echo "<p> {$_SESSION['username']} </p>"; ?></div>
                  </div>
              </div>
              <a href = "../../BE/logout.php">
              <button class="logout-btn" onclick = "return confirm('Are you sure you want to logout?');">
                  <img src="../../Images/right-from-bracket-solid-full.svg" alt="exit" class="exit-icon"/>
              </button>
              </a>
          </div>
        </div>



        <section class="animal-intake">  
            <form action = 'addTreatment.php' method = "post">
                <!-- Animal Information -->
                <fieldset>
                    <legend>Treatment Details</legend>
                    <div class="grid">
                        <div>
                            <label for="animal_id">Animal ID</label>
                            <select id="species" name="animal_id">
                                <option value="">Select Animal</option>
                                <?php 
                                    $query = "SELECT AnimalID, Name FROM animal";
                                    $res = $conn->query($query);
                                    while($row = $res->fetch_assoc()){
                                        echo "<option value = \"{$row['AnimalID']}\">{$row['AnimalID']} - {$row['Name']}</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="description">
                            <label for="description">Description</label>
                            <textarea id="animal-name" name="description"></textarea>
                        </div>

                        <div>
                            <label for="med">Medication Administered</label>
                            <select id="medication" name="med">
                                <option value="">Select Medication</option>
                                <?php 
                                    $q = "SELECT * from inventory WHERE itemCategory != 'Food'";
                                    $result = $conn->query($q);
                                    while ($r = $result->fetch_assoc()){
                                        echo "<option value = \"{$r['itemID']}\"> {$r['itemName']} - {$r['itemCategory']} - Current in stock: {$r['Amount']}</option>";
                                    }
                                ?>
                            </select>
                        </div>

                        <div class="med-amount">
                        <label for="amount">Quantity Administered</label>
                        <input type="number" name="amount" min="0" max="5">
                        </div>

                        <div class="checkbox-group">
                            <label>
                                <input type="checkbox" name="vaccinate">
                                Vaccinate
                            </label><br>
                            <label>
                                <input type="checkbox" name="sterilize">
                                Sterilize
                            </label>
                        </div>

                        <div>
                            <label for="date">Date</label>
                            <input type="date" id="animal-name" name="date">
                        </div>

                        <div>
                            <label for="date">Time</label>
                            <input type="time" id="animal-name" name="time">
                        </div>
                    </div>
                </fieldset>

                <!-- Buttons -->
                <div class="form-actions">
                    <button type="submit" class="form-btn" name = 'submit'>Record Treatment</button>
                    <button type="reset" class="form-btn">Clear Form</button>
                </div>
            </form>
        </section>

        <script>
          document.addEventListener('DOMContentLoaded', function() {
              // Toggle sidebar
              const sidebar = document.querySelector('.sidebar');
              const mainContent = document.querySelector('.main-content');
              const toggleButton = document.querySelector('.toggle-sidebar');
              const toggleIcon = toggleButton.querySelector('.toggle-icon'); 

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

    </main>
</body>
</html>

