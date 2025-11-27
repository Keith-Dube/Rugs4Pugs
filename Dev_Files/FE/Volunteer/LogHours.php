<?php
  session_start();
  if (!(isset($_SESSION['username']) && ($_SESSION['role'] == 'Volunteer'))) {
      header("Location: ../loginForm.php");
      exit();
  } 
  require "../../BE/connection.php";

  if (isset($_POST['submit'])) {
      $UserId = $_SESSION['username'];
      $Date= $_POST['Date'];
      $Duration= $_POST['Duration'];
      $Description= $_POST['Description'];

      $sqli = "INSERT INTO interaction(`UserID(Volunteer)`, Date, `Duration(hours)`, Description)
               VALUES('$UserId', '$Date','$Duration','$Description')";

      $result= $conn->query($sqli);
      if($result == FALSE){
          echo "<script>alert('Error: $conn->error');</script>";
      } else {
          echo "<script>alert('Task Logged Succesfully');</script>";
      }
  }

  /* Total hours worked */
  $UserId = $_SESSION['username'];
  $hoursSql = "SELECT SUM(`Duration(hours)`) AS total_hours 
               FROM interaction 
               WHERE `UserID(Volunteer)` = '$UserId'";
  $hoursResult = $conn->query($hoursSql);
  $totalHours = 0;

  if ($hoursResult && $row = $hoursResult->fetch_assoc()) {
      $totalHours = $row['total_hours'] ?? 0;
  }

   /* Total activities completed */
  $activitiesSql = "SELECT COUNT(`InteractionID`) AS total_activities 
                    FROM interaction 
                    WHERE `UserID(Volunteer)` = '$UserId'";
  $activitiesResult = $conn->query($activitiesSql);
  $totalActivities = 0;

  if ($activitiesResult && $row = $activitiesResult->fetch_assoc()) {
      $totalActivities = $row['total_activities'] ?? 0;
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>R4P | Logging Hours</title>
  <link rel="stylesheet" href="../../CSS/Voldash.css">
</head>
<body>

  <!-- Sidebar Navigation -->
  <div class="sidebar">
    <div class="sidebar-header">
      <div class="sidebar-logo">
        <img src="../../Images/Orange Logo.PNG" alt="SPCA Logo" class="logo-img">
      </div>
      <div class="sidebar-brand">
        Rugs For Pugs 
        <p><?php echo $_SESSION['role']; ?></p>
      </div>
    </div>
          
    <ul class="sidebar-nav"> <!--start of nav-->
      <li><a href="../Volunteer/VolunteerLanding.php" class="nav-link">
        <div class="nav-icon">
          <img src="../../Images/dash-chart-simple-solid-full.svg" class="dash-icon-img">
        </div>
        <span class="nav-text">Dashboard</span>
      </a></li>

      <li><a href="../Volunteer/LogHours.php" class="nav-link active">
        <div class="nav-icon">
          <img src="../../Images/dash-users-solid-full.svg" class="dash-icon-img">
        </div>
        <span class="nav-text">Log Hours</span>
      </a></li>

      <li class="nav-item">
        <a href="../Admin/AnimalManagement.php" class="nav-link">
          <div class="nav-icon">
            <img src="../../Images/dash-paw-solid-full.svg" class="dash-icon-img">
          </div>
          <span class="nav-text">View Animals</span>
        </a>
      </li>

      <li><a href="../CrueltyReportingDash.php" class="nav-link">
        <div class='nav-icon'>
          <img src="../../Images/dash-triangle-exclamation-solid-full.svg" class="dash-icon-img">
        </div>
        <span class='nav-text'>Cruelty Reports</span>
      </a></li>
    </ul> <!--end of nav-->
              
    <button class="toggle-sidebar">
      <img src="../../Images/circle-chevron-left-solid-full.svg" alt="exit" class="toggle-icon">
    </button>
  </div>

  <main class="main-content">
    <!-- Top Header -->
    <div class="top-header">
      <div class="page-header">
        <span class="header">Volunteer Activities</span>
      </div>
        
      <div class="user-menu">
        <div class="user-info">
          <div class="user-avatar">
            <p><?php echo strtoupper($_SESSION['name'])[0] . strtoupper($_SESSION['surname'])[0]; ?></p>
          </div>
          <div class="user-details">
            <div class="user-name">
              <p><?php echo $_SESSION['name'] . " " . $_SESSION['surname']; ?></p>
              <p><?php echo $_SESSION['username']; ?></p>
            </div>
            <div class="user-role">
              <p><?php echo $_SESSION['role']; ?></p>
            </div>
          </div>
        </div>
        <a href="../../BE/logout.php">
          <button class="logout-btn" onclick="return confirm('Are you sure you want to logout?');">
            <img src="../../Images/right-from-bracket-solid-full.svg" alt="exit" class="exit-icon"/>
          </button>
        </a>
      </div>
    </div>

    <section class="dashboard-content">
      <div class="section-title">
        <h2>Donations Overview</h2>
      </div>

      <div class="main">
        <div class="centered-content">
          <header class="admin-header">
            <h1>Log Volunteer Tasks</h1>
          </header>

          <section class="info-grid">
            <div class="info-card">
              <h3>Hours worked</h3>
              <p><?php 
                $UserId = $_SESSION['username'];
                $hoursSql = "SELECT SUM(`Duration(hours)`) AS total_hours 
                            FROM interaction 
                            WHERE `UserID(Volunteer)` = '$UserId'";
                $hoursResult = $conn->query($hoursSql)->fetch_assoc()['total_hours'];
                echo "$hoursResult";
               ?></p>
            </div>

            <div class="info-card">
              <h3>Activities completed</h3>
              <p><?php 
                $activitiesSql = "SELECT COUNT(`InteractionID`) AS total_activities 
                                  FROM interaction 
                                  WHERE `UserID(Volunteer)` = '$UserId'";
                $activitiesResult = $conn->query($activitiesSql)->fetch_assoc()['total_activities'];
                echo "$activitiesResult";
              ?></p>
            </div>
          </section>

          <form class="Work-form" action="LogHours.php" method="post" enctype="multipart/form-data">
            <input name="Date" type="date" placeholder="Date" required><br>
            <input name="Duration" type="number" max="8" placeholder="Hours worked" required><br>
            <textarea id="Description" name="Description" rows="14" cols="50" placeholder="Write Interactions here" required></textarea><br>
            <button type="submit" class="form-btn" name="submit">Record Hours</button>
            <button type="reset" class="form-btn">Clear Form</button>
          </form>
        </div>
      </div>
    </section>
  </main>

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

        // Swap the sidebar toggle icon (you can change to right-arrow if needed)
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