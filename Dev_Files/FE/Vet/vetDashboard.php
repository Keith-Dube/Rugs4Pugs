<?php 
    session_start();
    if (!(isset($_SESSION['username']) && ( $_SESSION['role'] == 'Veterinarian'))) {
      header("Location: loginForm.php");
      exit();
    } 
    require '../../BE/connection.php';
    
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Veterinarian Dashboard</title>
  <link rel="stylesheet" href="../../CSS/vetDashboard.css">
</head>
<body>

  <!-- Sidebar Navigation -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <h2>Rug4Pugs</h2>
      <img src="../../Images/White logo.PNG" alt="Logo">
    </div>
    <nav>
      <ul>
        <!--Check user aaccess when displaying nav-->
        <li><a href="vetDashboard.php" class="active"> Dashboard</a></li>
        <li><a href="../Admin/AnimalManagement.php"> Animal Management</a></li>
        <li><a href="../medicalRecords.php"> Medical Records</a></li>
        <li><a href="../CrueltyReportingDash.php"> Cruelty Reports</a></li>
      </ul>
    </nav>
    <div class="current-user">
        <div><img src="../../Images/pochita.jpg" alt="../../Images/jake.jpg"></div>
        <div><?= "<p> {$_SESSION['name']} {$_SESSION['surname']} </p>" ?>
            <?php echo "<p> {$_SESSION['username']} </p>"; ?>
            <a href = '../BE/logout.php'><input type='button' class="add-animal-btn" name = "logout" value='logout'></a>
        </div>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main">
    <section class="admin-header">
        <div>
            <header class="header">
                <h1>Welcome, <?php echo "{$_SESSION['name']}";?></h1>
            </header>
        </div>
    </section>

    
    


    <section class="table-container">
      <h2>Current Inventory in Stock</h2>

      


    </section>
    
  </main>
  </body>
  </html>
  
