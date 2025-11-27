<?php
  session_start();
  if (!(isset($_SESSION['role']) && ($_SESSION['role'] == 'Admin' || $_SESSION['role'] == 'Volunteer'|| $_SESSION['role'] == 'Veterinarian' ))) {
    header("Location: ../loginForm.php");
    exit();
  } 
  include '../../BE/connection.php';
?>

<!-- Admin Dashboard -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SPCA Animal Archive</title>
  <link rel="stylesheet" href="../../CSS/AnimalManagement.css">
</head>
<body>

  <!-- Sidebar Navigation -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <h2>Rug4Pugs</h2>
      <img src="../../Images/White Logo.png" alt="../../Images/Black logo.PNG">
    </div>
    <nav>
      <ul>
        <?php
          if ($_SESSION['role'] == 'Admin') {//directs the admin and vet to their correct dashboards - Kyle
            echo "<li><a href='AdminIndex.php' class='active'> Dashboard</a></li>";
          }
        ?>
        
        <li><?php 
          if ($_SESSION['role'] == 'Volunteer') {
            echo "<li><a href='../Volunteer/LogHours.php'>Log Hours</a></li>";
          }
        ?></li>
        <li><a href="AnimalManagement.php"> Animal Management</a></li>
        <?php 
          if ($_SESSION['role'] == 'Admin' || $_SESSION['role'] == 'Veterinarian') {
            echo "<li><a href='../medicalRecords.php'> Medical Records</a></li>";
            echo "<li><a href='../inventory.php'> Inventory</a></li>";
            
          }
        ?>
        <li><a href="../CrueltyReportingDash.php"> Cruelty Reports</a></li>
        <?php
           if ($_SESSION['role'] == "Admin"){
            echo "<li><a href='kennelManagement.php'> Kennel Management</a></li>";
            echo "<li><a href='userManagement.php'> User/Role Management</a></li>";
            echo "<li><a href='viewDonations.php'> Donations & Sponsors</a></li>";
            echo "<li><a href='../reports.php'> Reports & Analytics</a></li>";
            echo "<li><a href='../notifications.php'> Notifications</a></li>";
          }
        ?>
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
                <h1>Animal Archive</h1>
            </header>
        </div>
    </section>

    <!--Search and Filter-->
    <section class="search-controls">
      <div class = "search-bar">
        <img src="../../Images/search_icon.svg" alt="Search Icon" class="search-icon">
        <div>
          <form method="GET">
            <input type="text" id="searchInput" name="search" placeholder="Search by Name, Species, Breed...">
            <input type="submit" id="searchBtn" name="searchBtn" value="Search">
          </form>
        </div>
      </div>
      <div>
        <form method="GET">
          <select name="filterSpecies" id="filterSpecies">
            <option value="All">All Species</option>
            <option value="Dog">Dog</option>
            <option value="Cat">Cat</option>
            <option value="Bird">Bird</option>
            <option value="Rabbit">Rabbit</option>
          </select>

          <select name="filterVaccination" id="filterStatus">
            <option value="All">All Vaccination Statuses</option>
            <option value="Yes">Vaccinated</option>
            <option value="No">Not Vaccinated</option>
          </select>

          <select name="filterSterilisation" id="filterSpecies">
            <option value="All">All Sterilisation Statuses</option>
            <option value="Yes">Sterilised</option>
            <option value="No">Not Sterilised</option>
          </select>

          <select name="filterMedicalClearance" id="filterSpecies">
            <option value="All">All Medical Clearance Statuses</option>
            <option value="Yes">Medically Cleared</option>  
            <option value="No">Not Medically Cleared</option>
          </select>


          <select name="filterAge" id="filterAge">
            <option value="All">All Ages</option>
            <option value="Baby">Baby (&lt;1 year)</option>
            <option value="Young">Young (1-3 years)</option>
            <option value="Adult">Adult (4-7 years)</option>
            <option value="Senior">Senior (8+ years)</option>
          </select>

          <input id="applyFilters" type="submit" name="Apply" value="Apply">
          <button id="clearFilters">Clear Filters</button>
        </form>
      </div>
    </section>

    <!-- Animal Cards Section (populated by JS) -->
    <section class="table-container" id="table-container">
      <div class="table-wrap">        
        <table class="animal-table">
          <thead>
            <tr>
              <th>Animal ID</th>
              <th>Image</th>
              <th>Name</th>
              <th>Breed</th>
              <th>Age</th>
              <th>Gender</th>
              <th>Vaccinated</th>
              <th>Sterilised</th>
              <?php if ($_SESSION['role'] == 'Admin') echo "<th colspan=\"2\" class=\"col-actions\">Actions</th>"; ?>
            </tr>
          </thead>
          <tbody id="tbody">
            <?php
              // Displaying filter info
              $displayMsg = "Displaying All Animals";
              if (isset($_GET['filterSpecies']) && $_GET['filterSpecies'] != "All") {
                $displayMsg = "Displaying all {$_GET['filterSpecies']}s";
              }

              // Build base query
              $sql = "SELECT * FROM animal WHERE (Deleted = TRUEE) ";

              // Apply filters if form submitted
              if (isset($_GET['Apply'])) {
                // Species filter
                if (isset($_GET['filterSpecies']) && $_GET['filterSpecies'] != "All") {
                  $species = $conn->real_escape_string($_GET['filterSpecies']);
                  $sql .= " AND Species = '$species'";
                }
                // Vaccination filter
                if (isset($_GET['filterVaccination']) && $_GET['filterVaccination'] != "All") {
                  $status = $conn->real_escape_string($_GET['filterVaccination']);
                  $sql .= " AND Vaccinated = '$status'";
                  $displayMsg .= " (Vaccination: $status)";
                }
                // Sterilisation filter
                if (isset($_GET['filterSterilisation']) && $_GET['filterSterilisation'] != "All") {
                  $status = $conn->real_escape_string($_GET['filterSterilisation']);
                  $sql .= " AND Sterilised = '$status'";
                  $displayMsg .= " (Sterilisation: $status)";
                }
                // Medical clearance filter
                if (isset($_GET['filterMedicalClearance']) && $_GET['filterMedicalClearance'] != "All") {
                  $status = $conn->real_escape_string($_GET['filterMedicalClearance']);
                  $sql .= " AND MedicallyCleared = '$status'";
                  $displayMsg .= " (Medical Clearance: $status)";
                }
                // Age filter
                if (isset($_GET['filterAge']) && $_GET['filterAge'] != "All") {
                  $ageFilter = $_GET['filterAge'];
                  switch ($ageFilter) {
                    case "Baby":
                      $sql .= " AND Age < 1";
                      break;
                    case "Young":
                      $sql .= " AND Age >= 1 AND Age <= 3";
                      break;
                    case "Adult":
                      $sql .= " AND Age >= 4 AND Age <= 7";
                      break;
                    case "Senior":
                      $sql .= " AND Age >= 8";
                      break;
                  }
                  $displayMsg .= " (Age: $ageFilter)";
                }
              }

              echo $displayMsg;

              // Debug: print the final SQL query
              // echo '<div style="color:red; font-size:small;">SQL: ' . htmlspecialchars($sql) . '</div>';

              // Search
              if (isset($_GET['searchBtn'])) {
                $search = $conn->real_escape_string($_GET['search']);
                $sql .= " AND (Name LIKE '%$search%' OR Species LIKE '%$search%' OR Breed LIKE '%$search%')";
              }

              $result = $conn->query($sql);

              if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                  echo "<tr>";
                  echo "<td>" . $row['AnimalID'] . "</td>";
                  echo "<td><img src=\"..\\..\\Images\\${row['Image']}\" alt=\"${row['Name']}\" style=\"width:80px;height:auto;\"></td>";
                  echo "<td>" . $row['Name'] . "</td>";
                  echo "<td>" . $row['Breed'] . "</td>";
                  echo "<td>" . $row['Age'] . "</td>";
                  echo "<td>" . $row['Sex'] . "</td>";
                  echo "<td>" . ($row['Vaccinated'] ) . "</td>";
                  echo "<td>" . ($row['Sterilised'] ) . "</td>";
                  if ($_SESSION['role'] == 'Admin') {
                    echo "<td><a href=\"updateAnimal.php?AnimalID={$row['AnimalID']}\" class=\"edit-btn\">Edit</a></td>";
                    echo "<td><a href=\"../../BE/deleteRecords.php\" class=\"delete-btn\">Delete</a></td>";
                    
                  }
                  echo "</tr>";
                }
              } else {
                echo "<tr><td colspan='8'>No animals found</td></tr>";
              }
              $conn->close();
            ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- Modal: Edit -->
    <div id="modal" class="modal">
      <div class="modal-card">
        <div class="modal-head">
          <div id="modalTitle" class="modal-title">Edit Record</div>
          <button class="close" id="close">x</button>
        </div>
        <form class="recordForm">
          <div class="modal-body">
            <div class="form-grid">
              <div class="full">
                  <label for="email">Email</label>
                  <input type="text" id="email" name="email" class="field" placeholder="Enter Email" required>
              </div>

              <div>
                  <label for="name">Name</label>
                  <input type="text" id="name" name="name" class="field" placeholder="Enter Name" required>
              </div>

              <div>
                  <label for="surname">Surname</label>
                  <input type="text" id="surname" name="surname" class="field" placeholder="Enter Surname" required>
              </div>

              <div>
                  <label for="psw">Password</label>
                  <input type="password" id="psw" name="psw" class="field" placeholder="Enter Password" required>
              </div>

              <div>
                  <label for="phoneNum">Phone Number</label>
                  <input type="tel" id="phoneNum" name="phoneNum" class="field" placeholder="Enter Phone Number" required>
              </div>

              <div>
                  <label for="role">Role</label>
                  <select id="role" name="role" class="field" required>
                      <option value="">-- Select Role --</option>
                      <option value="Admin">Admin</option>
                      <option value="Vet">Vet</option>
                      <option value="Volunteer">Volunteer</option>
                      <option value="Public">Public</option>
                  </select>
              </div>
            </div>
          </div>
          <div class="modal-actions">
            <button type="button" class="cancel-btn" id="cancel-btn">Cancel</button>
            <button id="save-btn" class="save-btn" type="submit">Save Changes</button>
          </div>
        </form>
      </div>
    </div>


    <script>
        const editButtons = document.querySelectorAll('.edit-btn');
        const modal = document.getElementById("modal");
        const closeBtn = document.getElementById("close");
        const cancelBtn = document.getElementById("cancel-btn");

        // Loop through each edit button and add a click event listener
        editButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                modal.style.display = "flex";
                document.body.classList.add('modal-open');
            });
        });

        
        closeBtn.onclick = function() {
            modal.style.display = "none";
            document.body.classList.remove('modal-open');
        };

        cancelBtn.onclick = function() {
            modal.style.display = "none";
            document.body.classList.remove('modal-open');
        };

        /*window.onclick = function(event) {
            if (event.target === modal) {
                modal.style.display = "none";
                document.body.classList.remove('modal-open');
            }
        };*/
      
    </script>

  </main>

  <!-- <script src="/Rugs-For-Pugs/Dev_Files/JS/AnimalManagement.js"></script> -->
</body>
</html>

