<?php 
    session_start();
    if (!(isset($_SESSION['username']) && ($_SESSION['role'] == 'Admin'))) {
      header("Location: ../loginForm.php");
      exit();
    } 
    require "../../BE/connection.php";

    if(isset($_POST['submit'])){
        $type = $_POST['type'];
        $insert = "INSERT INTO kennel (Type) 
        VALUES ('$type')";
        $result = $conn->query($insert);
        if($result){
            header("Location: kennelManagement.php?success=Kennel+added+successfully.");
            exit();
        }
        else{
            echo "<script>alert('Error: $conn->error');</script>";
        }
    }
    
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Kennel</title>
  <link rel="stylesheet" href="../../CSS/addTreatment.css">
  <link rel="icon" href="../../Images/White Logo.PNG" type="image/x-icon">
  
</head>
<body>

  <!-- Sidebar -->
   <div class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <img src="../../Images/Orange Logo.PNG" alt="SPCA Logo" class ="logo-img">
        </div>
        <div class="sidebar-brand">Rugs For Pugs<?php echo "<p>{$_SESSION['role']}<p>"; ?></div>
    </div>
   <ul class="sidebar-nav">
    <?php 
        if ($_SESSION['role'] == "Admin"){   
                echo " <li class=\"nav-item\">
                            <a href=\"AdminIndex.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-chart-simple-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Dashboard</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"AnimalManagement.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-paw-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Animal Management</span>
                            </a>
                    </li>";
                  echo  "<li class=\"nav-item\">
                            <a href=\"kennelManagement.php\" class=\"nav-link active\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/home.png\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Kennel Management</span>
                            </a>
                        </li>";
                 echo  "<li class=\"nav-item\">
                            <a href=\"../Admin/AdoptionManagement.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/stork.png\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Adoption Management</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"../medicalRecords.php\" class=\"nav-link\">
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

                echo "</li>
                        <li class=\"nav-item\">
                            <a href=\"../CrueltyReportingDash.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-triangle-exclamation-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Cruelty Reports</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"viewDonations.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-hand-holding-dollar-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Donations & Sponsors</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"userManagement.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-users-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">User Management</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"reports.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-chart-pie-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Reports & Analytics</span>
                            </a>
                        </li>";
            }
    ?>
   </ul>
   <button class="toggle-sidebar">
            <img src="../../Images/circle-chevron-left-solid-full.svg" alt="exit" class="toggle-icon">
        </button>
</div>

<main class="main-content">
   <!-- Top Header -->
            <div class="top-header">
                <div class="page-header">
                    <span class="header">Add Kennel</span>
                </div>
                <div class="user-menu">
                    <div class="user-info">
                        <div class="user-avatar"><?php echo "<p>" . strtoupper($_SESSION['name'])[0] . strtoupper($_SESSION['surname'])[0] . "</p>"; ?></div>
                        <div class="user-details">
                            <div class="user-name"><?= "<p> {$_SESSION['name']} {$_SESSION['surname']} </p>" ?> <?php echo "<p> {$_SESSION['username']} </p>"; ?></div>
                            <div class="user-role"><?php echo "<p>{$_SESSION['role']}</p>"; ?></div>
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
            <section class="login-section">>
                <div class="login-container">
                <form action = 'addKennel.php' method = "post">
                    <!-- Animal Information -->
                    <fieldset>
                        <h2>Kennel Details</h2>
                        <div class="grid">
                            <div>
                                <label for="type">Kennel Type</label>
                                    <select id="species" name="type" required>
                                    <option value="">Select Type</option>
                                    <option value="Dog">Dog</option>
                                    <option value="Cat">Cat</option>
                                </select>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Buttons -->
                    <div class="form-actions">
                        <button type="submit" class="form-btn" name = 'submit'>Add Kennel</button>
                        <button type="reset" class="form-btn">Clear Form</button>
                    </div>
                </form>
            </section>
            </section>


        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle sidebar
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.main-content');
            const toggleButton = document.querySelector('.toggle-sidebar');
            const toggleIcon = toggleButton.querySelector('i');
            
            toggleButton.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
                
                if (sidebar.classList.contains('collapsed')) {
                    toggleIcon.classList.remove('fa-chevron-left');
                    toggleIcon.classList.add('fa-chevron-right');
                } else {
                    toggleIcon.classList.remove('fa-chevron-right');
                    toggleIcon.classList.add('fa-chevron-left');
                }
            });
        });
    </script>
    </main>
</body>
</html>
