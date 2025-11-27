<?php
  session_start();
  if (!(isset($_SESSION['username']) && $_SESSION['role'] == 'Volunteer')) {
    header("Location: ../loginForm.php");
    exit();
  }
  require "../../BE/connection.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>R4P| Volunteer Dashboard</title>
  <link rel="stylesheet" href="../../CSS/VolLand.css">
</head>
<body>

  <!-- Sidebar Navigation -->
  <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <img src="../../Images/Orange Logo.PNG" alt="SPCA Logo" class ="logo-img">
                </div>
                <div class="sidebar-brand">Rugs For Pugs <?php echo "<p> {$_SESSION['role']} </p>"; ?></div>
            </div>
            
            <ul class="sidebar-nav"> <!--start of nav-->
                
            <li><a href="../Volunteer/VolunteerLanding.php" class="nav-link active">
                    <div class="nav-icon">
                        <img src="../../Images/dash-chart-simple-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">Dashboard</span>
                    </a></li>
             <li><a href="../Volunteer/LogHours.php" class="nav-link">
                    <div class="nav-icon">
                        <img src="../../Images/dash-users-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">Log Hours</span>
                    </a></li>
             <li class="nav-item">
                                    <a href="../Admin/AnimalManagement.php" class="nav-link">
                                        <div class="nav-icon">
                                            <img src="../../Images/dash-paw-solid-full.svg" class ="dash-icon-img">
                                        </div>
                                        <span class="nav-text">View Animals</span>
                                    </a>
                            </li>
            <li><a href="../CrueltyReportingDash.php" class="nav-link">
                    <div class='nav-icon'>
                        <img src="../../Images/dash-triangle-exclamation-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class='nav-text'> Cruelty Reports</span>
                    </a></li>
            </ul> <!--end of nav-->
                
            <button class="toggle-sidebar">
                <img src="../../Images/circle-chevron-left-solid-full.svg" alt="exit" class="toggle-icon">
            </button>
        </div>

       <div class="top-header">
          <div class="page-header">
              <span class="header">Voluteer Overview </span>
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


  <!-- Main Content -->
  <div class="centered-content">
    
    <header class="admin-header">
      <h1>Welcome, <?php echo $_SESSION['name'] ?></h1>
    </header>

    <section class="table-container" id="table-container">
      <table class="animal-table">
        <thead>
          <tr>
            <th>InteractionID</th>
            <th>Date</th>
            <th>Duration</th>
            <th>Description</th>
          </tr>
        </thead>
        <tbody>
           <?php
            //Current user ID
            $UserId = $_SESSION['username'];

            // Query crueltyreports table (no filters/search)

            $sql = "SELECT * FROM interaction WHERE `UserID(Volunteer)` = '$UserId'";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['InteractionID'] . "</td>";
                echo "<td>" . $row['Date'] . "</td>";
                echo "<td>" . $row['Duration(hours)'] . " hrs</td>";
                echo "<td>" . $row['Description'] . "</td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='9'>No reports found</td></tr>";
            }
          ?> 
        </tbody>
      </table>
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
  </div>

</body>
</html>