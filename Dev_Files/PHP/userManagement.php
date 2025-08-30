<?php
  session_start();
  if (!(isset($_SESSION['username']) && $_SESSION['role'] == 'admin')) {
    header("Location: ../HTML/loginForm.php");
    exit();
  }
  include '../PHP/connection.php';
?>

<!-- Admin Dashboard -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SPCA Animal Management</title>
  <link rel="stylesheet" href="../CSS/AnimalManagement.css">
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
    <div class="current-user">
        <div><img src="../Images/profile.jpg" alt="User-img"></div>
        <div><p><?= "{$_SESSION['name']} {$_SESSION['surname']}" ?></p>
            <p><?php echo "{$_SESSION['username']}"; ?></p>
        </div>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main">
    <section class="admin-header">
        <div>
            <header class="header">
                <h1>User Management</h1>
            </header>
        </div>
        <div>
            <a href = "registerStaff.php"><input type="button" class="add-animal-btn" name="add-animal" value="+ Add User"></a> <!--dw about the class-->
        </div>
    </section>

    <!--Search and Filter-->
    <section class="search-controls">
      <div class = "search-bar">
        <img src="../Images/search_icon.svg" alt="Search Icon" class="search-icon">
        <div>
          <input type="text" id="searchInput" placeholder="Search by Name, Surname, Role...">
          <button id="searchBtn">Search</button>
        </div>
      </div>
      <div>
<!-- work on this-->
        <select id="filterSpecies">
        </select>

        <select id="filterStatus">
        </select>

        <button id ="moreFilters">More Filters</button>

        <button id="clearFilters">Clear Filters</button>
      </div>
    </section>

    <!-- Animal Cards Section (populated by JS) -->
    <section class="table-container" id="table-container">
      <table class="animal-table">
        <thead>
          <tr>
            <th>User ID</th>
            <th>Name</th>
            <th>Surname</th>
            <th>Role</th>
            <th>Email</th>
            <th>Phone</th>
            <th colspan="2">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $sql = "SELECT * FROM user ";    //query edited by theo to view people currently in the system
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
              while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['UserID'] . "</td>";
                echo "<td>" . $row['Name'] . "</td>";
                echo "<td>" . $row['Surname'] . "</td>";
                echo "<td>" . $row['Role'] . "</td>";
                echo "<td>" . $row['email']  . "</td>";
                echo "<td>" . $row['PhoneNumber'] . "</td>";
                echo "<td><a href=\"#\" class=\"delete-btn\">Delete</a></td>";
                echo "<td><a href=\"#\" class=\"edit-btn\">Edit</a></td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='8'>No animals found</td></tr>";
            }
          ?>
        </tbody>
      </table>
    </section>
  </main>

  <!-- <script src="/Rugs-For-Pugs/Dev_Files/JS/AnimalManagement.js"></script> -->
</body>
</html>
