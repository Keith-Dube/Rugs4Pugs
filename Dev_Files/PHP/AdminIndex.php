<!-- Admin Dashboard -->
 <?php 
    session_start();
    if (!(isset($_SESSION['username']) && $_SESSION['role'] == 'Admin')) {
      header("Location: ../HTML/loginForm.php");
      exit();
    } 
    include '../PHP/connection.php';
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SPCA Admin Dashboard</title>
  <link rel="stylesheet" href="../CSS/dashboard.css">
</head>
<body>

  <!-- Sidebar Navigation -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <h2>Rug4Pugs</h2>
      <img src="../Images/Logo No Background.png" alt="Logo">
    </div>
    <nav>
      <ul>
        <li><a href="AdminIndex.php" class="active"> Dashboard</a></li>
        <li><a href="../HTML/AnimalManagement.php"> Animal Management</a></li>
        <li><a href="#"> Medical Records</a></li>
        <li><a href="#"> Cruelty Reports</a></li>
        <li><a href="#"> Donations & Sponsors</a></li>
        <li><a href="userManagement.php"> User/Role Management</a></li>
        <li><a href="#"> Reports & Analytics</a></li>
      </ul>
    </nav>
    <section class="current-user">
        <div><img src="#" alt="User-img"></div>
        <div><p><?php echo "{$_SESSION['name']} {$_SESSION['surname']}"; ?></p>
            <p><?php echo "{$_SESSION['username']}"; ?></p>
        </div> 
    </section>
  </aside>

  <!-- Main Content -->
  <main class="main">
    <header class="admin-header">
      <h1>Dashboard Overview</h1>
    </header>

    <!-- Quick info Section -->
    <section class="info-grid">
      <div class="info-card">
        <h3>Animals</h3>
        <p><?php
            $query = "SELECT COUNT(AnimalID) AS animals FROM animal WHERE (Deleted = FALSE) AND (Adopted = FALSE)";
            $res = $conn->query($query);
            if(!$res){
            }
            else{
                $row = $res->fetch_assoc();
                echo "<p>{$row['animals']}</p>";
            }
        ?></p>
      </div>
      <div class="info-card">
        <h3>Pending Adoptions</h3>
        <p>14</p>
      </div>
      <div class="info-card">
        <h3>Cruelty Reports</h3>
        <p>6</p>
      </div>
      <div class="info-card">
        <h3>Donations</h3>
        <p><?php
            $query = "SELECT SUM(Amount) AS donations FROM donation";
            $res = $conn->query($query);
            if(!$res){
            }
            else{
                $row = $res->fetch_assoc();
                echo "R ".number_format($row['donations'],2);
            }
        ?></p>
      </div>
    </section>

    <section class = "main-content">

    </section>
  </main>

</body>
</html>
