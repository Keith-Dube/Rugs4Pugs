<?php
  session_start();
  if (!(isset($_SESSION['role']) && $_SESSION['role'] == 'Admin')) {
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
        <li><a href="../PHP/AdminIndex.php" class="active"> Dashboard</a></li>
        <li><a href="AnimalManagement.php"> Animal Management</a></li>
        <li><a href="#"> Medical Records</a></li>
        <li><a href="#"> Cruelty Reports</a></li>
        <li><a href="#"> Donations & Sponsors</a></li>
        <li><a href="../PHP/userManagement.php"> User/Role Management</a></li>
        <li><a href="#"> Reports & Analytics</a></li>
      </ul>
    </nav>
    <div class="current-user">
        <div><img src="/Rugs-For-Pugs/Dev_Files/Images/profile.jpg" alt="User-img"></div>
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
                <h1>Animal Management</h1>
            </header>
        </div>
        <div>
            <a href = "../PHP/intake.php"><input type="button" class="add-animal-btn" name="add-animal" value="+ Add Animal"></a>
        </div>
    </section>

    <!--Search and Filter-->
    <section class="search-controls">
      <div class = "search-bar">
        <img src="../Images/search_icon.svg" alt="Search Icon" class="search-icon">
        <div>
          <input type="text" id="searchInput" placeholder="Search by Name, Species, Breed...">
          <button id="searchBtn">Search</button>
        </div>
      </div>
      <div>
        <select id="filterSpecies">
          <option value="">All Species</option>
          <option value="Dog">Dog</option>
          <option value="Cat">Cat</option>
          <option value="Bird">Bird</option>
          <option value="Rabbit">Rabbit</option>
        </select>

        <select id="filterStatus">
          <option value="">All Statuses</option>
          <option value="Available">Available</option>
          <option value="Adopted">Adopted</option>
          <option value="Fostered">Fostered</option>
          <option value="Pending">Pending</option>
        </select>

        <select id="filterAge">
          <option value="">All Ages</option>
          <option value="Baby">Baby (&lt;1 year)</option>
          <option value="Young">Young (1-3 years)</option>
          <option value="Adult">Adult (4-7 years)</option>
          <option value="Senior">Senior (8+ years)</option>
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
            <th>Image</th>
            <th>Name</th>
            <th>Breed</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Vaccinated</th>
            <th>Sterilised</th>
            <th colspan="2">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $sql = "SELECT * FROM animal WHERE (Deleted = FALSE) AND (Adopted = FALSE)";    //query edited by theo to view animals currently in the system
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
              while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td><img src=\"${row['Image']}\" alt=\"${row['Name']}\" style=\"width:80px;height:auto;\"></td>";
                echo "<td>" . $row['Name'] . "</td>";
                echo "<td>" . $row['Breed'] . "</td>";
                echo "<td>" . $row['Age'] . "</td>";
                echo "<td>" . $row['Sex'] . "</td>";
                echo "<td>" . ($row['Vaccinated'] ? "Yes" : "No") . "</td>";
                echo "<td>" . ($row['Sterilised'] ? "Yes" : "No") . "</td>";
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
