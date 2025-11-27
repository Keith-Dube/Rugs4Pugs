<?php
  session_start();
  if (!(isset($_SESSION['role']) && ($_SESSION['role'] == 'Admin' || $_SESSION['role'] == 'Volunteer'|| $_SESSION['role'] == 'Veterinarian' ))) {
    header("Location: loginForm.php");
    exit();
  } 
  require '../BE/connection.php';
?>

<!-- Admin Dashboard -->
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPCA Cruelty Reports</title>
    <link rel="stylesheet" href="../CSS/viewCrueltyReports.css">
    <link rel="icon" href="../Images/White Logo.PNG" type="image/x-icon">
  </head>
  <body>

    <!-- Sidebar Navigation -->
    <div class="sidebar">
      <div class="sidebar-header">
          <div class="sidebar-logo">
              <img src="../Images/Orange Logo.PNG" alt="SPCA Logo" class ="logo-img">
          </div>
          <div class="sidebar-brand">R4P <?php echo "<p> {$_SESSION['role']} </p>"; ?></div>
      </div>
            
      <ul class="sidebar-nav"> <!--start of nav-->
        <?php
            if ($_SESSION['role'] == "Admin"){   
                echo " <li class=\"nav-item\">
                            <a href=\"../FE/Admin/AdminIndex.php\" class=\"nav-link active\">
                                <div class=\"nav-icon\">
                                    <img src=\"../Images/dash-chart-simple-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Dashboard</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"../FE/Admin/AnimalManagement.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../Images/dash-paw-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Animal Management</span>
                            </a>
                    </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"../FE/medicalRecords.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../Images/dash-kit-medical-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Medical Records</span>
                            </a>";
                echo "  </li>
                        <li class=\"nav-item\">
                            <a href=\"../FE/CrueltyReportingDash.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../Images/dash-triangle-exclamation-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Cruelty Reports</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"../FE/Admin/viewDonations.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../Images/dash-hand-holding-dollar-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Donations & Sponsors</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"../FE/Admin/userManagement.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../Images/dash-users-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">User Management</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"../FE/Admin/reports.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../Images/dash-chart-pie-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Reports & Analytics</span>
                            </a>
                        </li>";
                    
            }else if ( $_SESSION['role'] == 'Veterinarian') {
                      echo "  <li class=\"nav-item\">
                                <a href=\"../FE/medicalRecords.php\" class=\"nav-link\">
                                    <div class=\"nav-icon\">
                                        <img src=\"../Images/dash-kit-medical-solid-full.svg\" class =\"dash-icon-img\">
                                    </div>
                                    <span class=\"nav-text\">Medical Records</span>
                                </a>";
                      echo "  <li>
                                <a href='../FE/inventory.php'> 
                                    <div class=\"nav-icon\">
                                            <img src=\"../Images/dash-kit-medical-solid-full.svg\" class =\"dash-icon-img\">
                                    </div>
                                    <span class=\"nav-text\">Invetory</span>
                                </a>
                            </li>";
                      echo "  <li>
                                <a href='../FE/CrueltyReportingDash.php'> Cruelty Reports</a>
                                    <div class=\"nav-icon\">
                                            <img src=\"../Images/dash-kit-medical-solid-full.svg\" class =\"dash-icon-img\">
                                    </div>
                                    <span class=\"nav-text\">Cruelty Reports</span>
                            </li>";
            } else if ($_SESSION['role'] == 'Volunteer') {
                      echo "<li><a href='../FE/Volunteer/VolunteerLanding.php' class='nav-link'>
                            <div class='nav-icon'>
                                <img src='../Images/dash-triangle-exclamation-solid-full.svg\' class ='dash-icon-img'>
                            </div>
                            <span class='nav-text'>Dashboard</span>
                            </a></li>";
                      echo "<li><a href='../FE/Volunteer/LogHours.php' class='nav-link'>
                            <div class='nav-icon'>
                                <img src='../Images/Images/circle-chevron-left-solid-full.svg' class ='dash-icon-img'>
                            </div>
                            <span class='nav-text'>Log Hours</span>
                            </a></li>";
                      echo "  <li class=\"nav-item\">
                                            <a href=\"../FE/Admin/AnimalManagement.php\" class=\"nav-link\">
                                                <div class=\"nav-icon\">
                                                    <img src=\"../Images/dash-paw-solid-full.svg\" class =\"dash-icon-img\">
                                                </div>
                                                <span class=\"nav-text\">Animal Management</span>
                                            </a>
                                    </li>";
                      echo "<li><a href='../FE/CrueltyReportingDash.php' class='nav-link'>
                            <div class='nav-icon'>
                                <img src='../Images/dash-kit-medical-solid-full.svg' class ='dash-icon-img'>
                            </div>
                            <span class='nav-text'> Cruelty Reports</span>
                            </a></li>";
            } 
        ?>
      </ul> <!--end of nav-->
                
      <button class="toggle-sidebar">
          <img src="../Images/circle-chevron-left-solid-full.svg" alt="exit" class="toggle-icon">
      </button>
    </div>


    <main class="main-content">
      <!-- Top Header -->
      <div class="top-header">
          <div class="page-header">
              <span class="header">Donations & Sponsors</span>
          </div>
          
          <div class="user-menu">
              <div class="user-info">
                  <div class="user-avatar">AJ</div>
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

        <section class="dashboard-content">
            <div class="section-title">
                <h2>Donations Overview</h2>
            </div>
            <main class="main">
            <div class="centered-content">
                <header class="admin-header">
                <h1>Logging Volunteer Hours Worked</h1>
                <section class="info-grid">
                    <div class="info-card">
                    <h3>Hours worked</h3>
                    <p>0</p>
                    </div>
                    <div class="info-card">
                    <h3>Activities completed</h3>
                    <p>14</p>
                    </div>
                </section>
                </header>
                <!-- Main Content -->
                <main class="main">
                
                    <!-- Quick info Section -->
                <section class="main-content">
                    <div class="Action-card">
                        <form class="Work-form" action="VolunteerDash.php" method="Post" enctype="multipart/form-data">
                        <select id="species" name="animal_id">
                            <option value="">Select Animal</option>
                            <?php 
                                $query = "SELECT AnimalID FROM animal";
                                $res = $conn->query($query);
                                while($row = $res->fetch_assoc()){
                                    echo "<option value = \"{$row['AnimalID']}\">{$row['AnimalID']}</option>";
                                }
                            ?>
                            </select>
                            <input name="Date" type="date" placeholder="Date" required><br>
                            <input name="Duration" type="number" max="8" placeholder="Hours worked" required><br>
                            <textarea id="Description" name="Description" rows="14" cols="50" placeholder="Write Interactions here" required></textarea><br>
                            <button type="submit" class="form-btn" name='submit'>Record Hours</button>
                            <button type="reset" class="form-btn">Clear Form</button>
                            </form>
                        </div>
                        </section>
                    </main>
                    <?php
                    if (isset($_POST['submit'])){
                    $UserId = $_SESSION['username'];
                    $AnimalID= $_POST['animal_id'];
                    $Date= $_POST['Date'];
                    $Duration= $_POST['Duration'];
                    $Description= $_POST['Description'];

                    $sqli = "INSERT INTO interaction(`UserID(Volunteer)`, AnimalID, Date,`Duration(hours)`, Description)
                                VALUES('$UserId', '$AnimalID','$Date','$Duration','$Description')";

                    
                    $result= $conn->query($sqli);
                    if($result == FALSE){
                            echo "Error:".$conn->error;
                        } else{
                            echo" Hours successfully submitted";
                        }
                    }
                    ?>
        
        <!-- aDD WHATVERR CODE HERE IT SHOULD BE FINE.... Style for tables .. you can get it in userManagement.css
              but please dont use the same css file the names become confusing 
              
              and style for the sidebar and other elements that come with this template you can get them on the dashboard.css 
              the names are kept consistent for these couple things and please dont be confused by the headingings that currently exist 
              you can edit them for whatever page you want to make
              
              N.B the nav bar in this example is for a page that can be accessed by multiple users if it feels confusing to edit it just for one user get the side bar 
              code in the AdminIndex.php 
              
              Good luclk.-->
            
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