<?php
  session_start();
  if (!(isset($_SESSION['username']) && ($_SESSION['role'] == 'Admin'))) {
      header("Location: ../loginForm.php");
      exit();
    } 
  require '../../BE/connection.php';
?>

<!-- Admin Dashboard -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Allocation Management</title>
  <link rel="stylesheet" href="../../CSS/AnimalManagement.css">
</head>
<body>

  <!-- Sidebar Navigation -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <h2>Rug4Pugs</h2>
      <img src="../../Images/White logo.PNG" alt="../../Images/Black logo.PNG">
    </div>
    <nav>
      <ul>
        <li><a href="AdminIndex.php"> Dashboard</a></li>
        <li><a href="AnimalManagement.php" class="active"> Animal Management</a></li>
        <li><a href="../medicalRecords.php"> Medical Records</a></li>
        <li><a href="kennelManagement.php"> Kennel Management</a></li>
        <li><a href="../CrueltyReportingDash.php"> Cruelty Reports</a></li>
        <li><a href="viewDonations.php"> Donations & Sponsors</a></li>
        <li><a href="userManagement.php"> User/Role Management</a></li>
        <li><a href="reports.php"> Reports & Analytics</a></li>
        <li><a href="../notifications.php"> Notifications</a></li>
      </ul>
    </nav>
    <div class="current-user">
        <div><img src="../../Images/pochita.jpg" alt="../../Images/jake.jpg"></div>
        <div><?= "<p> {$_SESSION['name']} {$_SESSION['surname']} </p>" ?>
            <?php echo "<p> {$_SESSION['username']} </p>"; ?>
            <a href = '../../BE/logout.php'><input type='button' class="add-animal-btn" name = "logout" value='logout'></a>
        </div>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main">
    <section class="admin-header">
        <div>
            <header class="header">
                <h1>Allocation Management</h1>
            </header>
        </div>
    </section>

    <!--Search and Filter-->
    <section class="search-controls">
      <div class = "search-bar">
        <img src="../../Images/search_icon.svg" alt="Search Icon" class="search-icon">
        <div>
          <form method ="GET">
            <input type="text" id="searchInput" name="search" placeholder="Search by Kennel, Animal ID, Species Housed...">
            <input type="submit" id="searchBtn" name="searchBtn" value="Search">
          </form>
        </div>
      </div>
      <div>
        <form method = "GET">
          <select  name = "filterSpecies" id="filterSpecies">
            <option value="All">All Species</option>
            <option value="Dog">Dog</option>
            <option value="Cat">Cat</option>
            <option value="Bird">Bird</option>
            <option value="Rabbit">Rabbit</option>
          </select>

          <select  name = "filterKennel" id="filterKennel">
            <option value="All">All Kennels</option>
            <?php 
              $get_kens = "SELECT KennelID FROM animalallocation GROUP BY KennelID";
              $r = $conn->query($get_kens);
              if($r->num_rows>0){
                while($row = $r->fetch_assoc()){
                  echo "<option value = '{$row['KennelID']}'>{$row['KennelID']}</option>";
                }
              }
            ?>
          </select>
          <input id="applyFilters" type="submit" name="Apply" value="Apply">
          <button id="clearFilters">Clear Filters</button>
        </form>
      </div>
    </section>

    <!-- Animal Cards Section (populated by JS) -->
    <section class="table-container" id="table-container">
      <table class="animal-table">
        <thead>
          <tr>
            <th>Kennel ID</th>
            <th>Number of Occupants</th>
            <th>Capacity</th>
            <th>Type</th>
            <th>Animal ID</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $displayMsg = "Displaying All Kennel Allocations";
            if (isset($_GET['filterSpecies']) && $_GET['filterSpecies'] != "All") {
              $displayMsg = "Displaying Allocations for {$_GET['filterSpecies']}s";
            }
            // Build the base query
            $sql = "SELECT animalallocation.KennelID, NumOccupants, Capacity, Type, AnimalID FROM kennel Join animalallocation ON kennel.KennelID = animalallocation.KennelID WHERE AllocationID = AllocationID ";    
            
          // Apply filters if form submitted
          if (isset($_GET['Apply'])) {
            // Species filter
            if (isset($_GET['filterSpecies']) && $_GET['filterSpecies'] != "All") {
              $species = $conn->real_escape_string($_GET['filterSpecies']);
              $sql .= " AND Type = '$species'";
            }
            // Gender filter
            if (isset($_GET['filterKennel']) && $_GET['filterKennel'] != "All") {
              $status = $conn->real_escape_string($_GET['filterKennel']);
              $sql .= " AND animalallocation.KennelID = $status";
              $displayMsg .= " (Kennel: $status)";
            }
          }
          echo "<div class='msg'>";
          echo "<p>$displayMsg</p>";
          echo "</div>";

          // Debug: print the final SQL query
          // echo '<div style="color:red; font-size:small;">SQL: ' . htmlspecialchars($sql) . '</div>';

          // Search
          if (isset($_GET['searchBtn'])) {
            $search = $conn->real_escape_string($_GET['search']);
            $sql .= " AND (animalallocation.KennelID LIKE '%$search%' OR Type LIKE '%$search%' OR AnimalID LIKE '%$search%')";
          }   
          $result = $conn->query($sql);
          if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . $row['KennelID'] . "</td>";
              echo "<td>" . $row['NumOccupants'] . "</td>";
              echo "<td>" . $row['Capacity'] . "</td>";
              echo "<td>" . $row['Type'] . "</td>";
              echo "<td>" . $row['AnimalID'] . "</td>";  
              echo "</tr>";
            }
          } else {
            echo "<tr><td colspan='6'>No allocations found</td></tr>";
          }
        ?>
        </tbody>
      </table>
    </section>
  </main>

</body>
</html>
