<?php
    session_start();
    if (!(isset($_SESSION['username']) && ($_SESSION['role'] == 'Admin'))) {
      header("Location: ../loginForm.php");
      exit();
    } 
    require '../../BE/connection.php';

    $error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Add Staff</title>
         <link rel="stylesheet" href="../../CSS/reg.css"> 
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
                    <img src="../../Images/home.png" class ="dash-icon-img">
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
                    <span class="header">Add Staff Member</span>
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
                <form action="../../BE/registerStaff.php" method="post" class="login-form">
                    <h2>Staff details</h2>
                    <?php
                        if (!empty($error)) {
                            echo "<div style=\"color: red; margin-bottom: 10px;\">" . htmlspecialchars($error) . "</div>";
                        }
                    ?>
                    <table>
                        <tr>
                            <td class="label"><label>First Name:</label></td>
                            <td><input class="elements" type="text" name="name" placeholder="First Name" required></td>
                        </tr>
                        <tr>
                            <td class="label"><label>Surname:</label></td>
                            <td><input class="elements" type="text" name="surname" placeholder="Last Name" required></td>
                        </tr>
                        <tr>
                            <td class="label"><label>Phone Number:</label></td>
                            <td><input class="elements" type="tel" pattern="^0[0-9]{9}$" name="number" placeholder="Contact Number" minlength="10" maxlength="10" required></td>
                        </tr>
                        <tr>
                            <td class="label"><label>Email:</label></td>
                            <td><input class="elements" type="email" name="email" placeholder="Email" required></td>
                        </tr>
                        <tr>
                            <td class="label"><label>Role:</label></td>
                            <td>
                                <select class="elements" id="species" name="role">
                                    <option value="">Select Role</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Veterinarian">Veterinarian</option>
                                    <option value="Volunteer">Volunteer</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="submit" value="Register" class="login-btn" name="submit"></td>
                            <td>
                                <input type="reset" value="Reset" class="login-btn">
                            </td>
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