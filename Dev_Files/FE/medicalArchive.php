<?php
  session_start();
  if (!(isset($_SESSION['username']) && ( $_SESSION['role'] == 'Veterinarian' || $_SESSION['role'] == 'Admin'))) {
      header("Location: loginForm.php");
      exit();
    } 
    require '../BE/connection.php';
  $error = $_GET['error'] ?? '';
  
  if (!empty($error)) {
      echo "<script>alert('" . htmlspecialchars($error) . "');</script>";
  }

  $success = $_GET['success'] ?? '';
    if (!empty($success)) {
        echo "<script>alert('" . addslashes($success) . "');</script>";
    }
?>

<!-- Admin Dashboard -->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>R4P | Medical Records Archive</title>
        <link rel="stylesheet" href="../CSS/UserManagement.css">
        <link rel="icon" href="../Images/White Logo.PNG" type="image/x-icon">
    </head>
    <body>
        <!-- Sidebar Navigation -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <img src="../Images/Orange Logo.PNG" alt="SPCA Logo" class ="logo-img">
                </div>
                <div class="sidebar-brand">Rugs For Pugs <?php echo "<p>{$_SESSION['role']}<p>"; ?></div>
            </div>
            
            <ul class="sidebar-nav"> <!--start of nav-->
                <?php
                    if ($_SESSION['role'] == "Admin"){
                            
                        echo " <li class=\"nav-item\">
                                    <a href=\"../FE/Admin/AdminIndex.php\" class=\"nav-link\">
                                        <div class=\"nav-icon\">
                                            <img src=\"../Images/dash-chart-simple-solid-full.svg\" class =\"dash-icon-img\">
                                        </div>
                                        <span class=\"nav-text\">Dashboard</span>
                                    </a>
                                </li>";
                        echo "  <li class=\"nav-item\">
                                    <a href=\"../FE/Admin/AnimalManagement.php\" class=\"nav-link\">
                                        <div class=\"nav-icon\">
                                            <img src=\"../Images/dash-paw-solid-full.svg\" class =\"dash-icon-img\">
                                        </div>
                                        <span class=\"nav-text\">Animal Management</span>
                                    </a>
                            </li>";
                        echo  "<li class=\"nav-item\">
                                    <a href=\"../FE/Admin/kennelManagement.php\" class=\"nav-link\">
                                        <div class=\"nav-icon\">
                                            <img src=\"../Images/home.png\" class =\"dash-icon-img\">
                                        </div>
                                        <span class=\"nav-text\">Kennel Management</span>
                                    </a>
                                </li>";
                        echo "  <li class=\"nav-item\">
                                    <a href=\"../FE/Admin/AdoptionManagement.php\" class=\"nav-link\">
                                        <div class=\"nav-icon\">
                                            <img src=\"../Images/stork.png\" class =\"dash-icon-img\">
                                        </div>
                                        <span class=\"nav-text\">Adoption Management</span>
                                    </a>
                                </li>";
                        echo "  <li class=\"nav-item\">
                                    <a href=\"medicalRecords.php\" class=\"nav-link active\">
                                        <div class=\"nav-icon\">
                                            <img src=\"../Images/dash-kit-medical-solid-full.svg\" class =\"dash-icon-img\">
                                        </div>
                                        <span class=\"nav-text\">Medical Records</span>
                                    </a>";

                        echo "  <li class=\"nav-item\">
                                    <a href=\"inventory.php\" class=\"nav-link\">
                                        <div class=\"nav-icon\">
                                            <img src=\"../Images/inventory.png\" class =\"dash-icon-img\">
                                        </div>
                                        <span class=\"nav-text\">Inventory</span>
                                    </a>
                                </li>";
                        echo "  </li>
                                <li class=\"nav-item\">
                                    <a href=\"CrueltyReportingDash.php\" class=\"nav-link\">
                                        <div class=\"nav-icon\">
                                            <img src=\"../Images/dash-triangle-exclamation-solid-full.svg\" class =\"dash-icon-img\">
                                        </div>
                                        <span class=\"nav-text\">Cruelty Reports</span>
                                    </a>
                                </li>";
                        echo "  <li class=\"nav-item\">
                                    <a href=\"Admin/viewDonations.php\" class=\"nav-link\">
                                        <div class=\"nav-icon\">
                                            <img src=\"../Images/dash-hand-holding-dollar-solid-full.svg\" class =\"dash-icon-img\">
                                        </div>
                                        <span class=\"nav-text\">Donations & Sponsors</span>
                                    </a>
                                </li>";
                        echo "  <li class=\"nav-item\">
                                    <a href=\"Admin/userManagement.php\" class=\"nav-link\">
                                        <div class=\"nav-icon\">
                                            <img src=\"../Images/dash-users-solid-full.svg\" class =\"dash-icon-img\">
                                        </div>
                                        <span class=\"nav-text\">User Management</span>
                                    </a>
                                </li>";
                        echo "  <li class=\"nav-item\">
                                    <a href=\"Admin/reports.php\" class=\"nav-link\">
                                        <div class=\"nav-icon\">
                                            <img src=\"../Images/dash-chart-pie-solid-full.svg\" class =\"dash-icon-img\">
                                        </div>
                                        <span class=\"nav-text\">Reports & Analytics</span>
                                    </a>
                                </li>";
                            
                    }

                    else if ( $_SESSION['role'] == 'Veterinarian') {
                          echo "  <li class=\"nav-item\">
                                    <a href=\"Admin/AnimalManagement.php\" class=\"nav-link\">
                                        <div class=\"nav-icon\">
                                            <img src=\"../Images/dash-paw-solid-full.svg\" class =\"dash-icon-img\">
                                        </div>
                                        <span class=\"nav-text\">View Animals</span>
                                    </a>
                            </li>";
                         echo "  <li class=\"nav-item\">
                                    <a href=\"medicalRecords.php\" class=\"nav-link active\">
                                        <div class=\"nav-icon\">
                                            <img src=\"../Images/dash-kit-medical-solid-full.svg\" class =\"dash-icon-img\">
                                        </div>
                                        <span class=\"nav-text\">Medical Records</span>
                                    </a>";
                      echo " <li class=\"nav-item\">
                                <a href=\"inventory.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../Images/inventory.png\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Inventory</span>
                            </a></li>";
                          echo "  <li class=\"nav-item\">
                                <a href=\"CrueltyReportingDash.php\" class=\"nav-link\">
                                    <div class=\"nav-icon\">
                                        <img src=\"../Images/dash-triangle-exclamation-solid-full.svg\" class =\"dash-icon-img\">
                                    </div>
                                    <span class=\"nav-text\">Cruelty Reports</span>
                                </a></li>";
                    }
                ?>
            </ul> <!--end of nav-->
                
            <button class="toggle-sidebar">
                <img src="../Images/circle-chevron-left-solid-full.svg" alt="exit" class="toggle-icon">
            </button>
        </div>

        
        <main class="main-content">
            <!-- Top Header -->
            <div class="top-header">
                <div class="page-header">
                    <span class="header">Medical Records Archive</span>
                </div>
                
                <div class="user-menu">
                    <div class="user-info">
                        <div class="user-avatar">AJ</div>
                        <div class="user-details">
                            <div class="user-name"><?= "<p> {$_SESSION['name']} {$_SESSION['surname']} </p>" ?> <?php echo "<p> {$_SESSION['username']} </p>"; ?></div>
                            <div class="user-role"><?php echo "<p> {$_SESSION['role']} </p>"; ?></div>
                        </div>
                    </div>
                    <a href = "../BE/logout.php">
                    <button class="logout-btn" onclick = "return confirm('Are you sure you want to logout?');">
                        <img src="../Images/right-from-bracket-solid-full.svg" alt="exit" class="exit-icon"/>
                    </button>
                    </a>
                </div>
            </div>


            <!-- Dashboard Content -->
            <section class="dashboard-content">
                <div class="overview-buttons">
                  <div class="section-title">
                      <h2>Medical Records Archive</h2>
                  </div>
                </div>

                <!-- Search and Filter for Treatments -->
                <section class="filter-section">
                    <div class="filter-header">
                        <h3>Filter Treatments</h3>
                        <span id="results-count">
                            <?php 
                                $displayMsg = "Displaying Deleted Treatment Records";
                                if (!empty($_GET['vetID'])) {
                                    $displayMsg = "Displaying Deleted Treatments by Veterinarian: {$_GET['vetID']}";
                                }
                                if(!empty($_GET['filterDate'])) {
                                    $dateFilter = htmlspecialchars($_GET['filterDate']);
                                    $interval ='';
                                    switch ($dateFilter) {
                                        case "Day":
                                            $interval = "Past Day";
                                            break;
                                        case "Week":
                                            $interval = "Past Week";
                                            break;
                                        case "Month":
                                            $interval = "Past Month";
                                            break;
                                        case "Months":
                                            $interval = "Past 6 Months";
                                            break;
                                        case "Year":
                                            $interval = "Past Year";
                                            break;
                                        case "Years":
                                            $interval = "Over 1 Year";
                                            break;
                                        }
                                    $displayMsg .= " ($interval)";
                                }
                                if(!empty($_GET['search'])) {
                                    $searchTerm = htmlspecialchars($_GET['search']);
                                    $displayMsg = "Search Results for '$searchTerm'";
                                }
                                echo $displayMsg;
                            ?>
                        </span>
                    </div>

                    <form method="get">
                        <div class="filter-grid">
                            <!-- Search -->
                            <div class="search-group">
                                <label for="search">Search</label>
                                <input type="text" 
                                    class="searchInput" 
                                    name="search" 
                                    placeholder="Search vet, animal ID, description, date..."
                                > 
                            </div>
                            
                            <!-- Vet filter -->
                            <div class="filter-group">
                            <label for="vetID">Veterinarian</label>
                            <select id="vetID" name="vetID">
                                <option value="">Any Vet</option>
                                <?php
                                    // Populate vet list from user table
                                    $vetResult = $conn->query("SELECT UserID, Name, Surname FROM user WHERE Role='Veterinarian'");
                                    if ($vetResult && $vetResult->num_rows > 0) {
                                        while ($vet = $vetResult->fetch_assoc()) {
                                            echo "<option value='{$vet['UserID']}'>{$vet['Name']} {$vet['Surname']} ({$vet['UserID']})</option>";
                                        }
                                    }
                                ?>
                            </select>
                            </div>

                            <div class="filter-group">
                                <label for="age">Age</label>
                                <select  name = "filterDate" id="filterDate">
                                    <option value="">Any Time</option>
                                    <option value="Day">Past Day</option>
                                    <option value="Week">Past Week</option>
                                    <option value="Month">Past Month</option>
                                    <option value="Months">Past 6 Months</option>
                                    <option value="Year">Past Year</option>
                                    <option value="Years">+1 Years</option>
                                </select>
                            </div>

                            <!-- Actions -->
                            <div class="filter-actions">
                                <input type="submit" class="btn btn-primary" name="apply" value="Apply Filters">
                                <input type="submit" class="btn btn-outline" name="reset" value="Reset Filters">
                            </div>
                        </div>
                    </form>  
                </section>


                <!-- Treatments Table Section -->
                <section class="table-container" id="table-container">
                    <div class="table-wrap">
                        <table class="user-table">
                            <thead>
                                <tr>
                                <th>Treatment ID</th>
                                <th>Veterinarian</th>
                                <th>Animal</th>
                                <th>Date</th>
                                <th>Description</th>
                                <th colspan="2" class="col-actions">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                <?php
                                    // Base query
                                    $sql = "SELECT TreatmentID, treatment.`UserID(Veterinarian)` AS VetID, 
                                                Name , Surname,
                                                AnimalID, Date, Description
                                            FROM treatment 
                                            JOIN user ON treatment.`UserID(Veterinarian)` = user.UserID
                                            WHERE (treatment.Deleted = TRUE)";

                                    // Apply filters
                                    if (isset($_GET['apply'])) {
                                        // Vet filter
                                        if (!empty($_GET['vetID'])) {
                                            $vetID = $conn->real_escape_string($_GET['vetID']);
                                            $sql .= " AND treatment.`UserID(Veterinarian)` = '$vetID'";
                                        }

                                        if(!empty($_GET['filterDate'])) {
                                            $dateFilter = $conn->real_escape_string($_GET['filterDate']);
                                            $now = "now()";
                                            switch ($dateFilter) {
                                            case "Day":
                                                $sql .= " AND timestampdiff(DAY,Date,$now) < 1 ";
                                                break;
                                            case "Week":
                                                $sql .= " AND timestampdiff(WEEK,Date,$now) < 1 ";
                                                break;
                                            case "Month":
                                                $sql .= " AND timestampdiff(MONTH,Date,$now) < 1 ";
                                                break;
                                            case "Months":
                                                $sql .= " AND timestampdiff(MONTH,Date,$now) < 7 ";
                                                break;
                                            case "Year":
                                                $sql .= " AND timestampdiff(YEAR,Date,$now) < 1 ";
                                                break;
                                            case "Years":
                                                $sql .= " AND timestampdiff(YEAR,Date,$now) >+ 1 ";
                                                break;
                                            }
                                        }
                                        
                                    }

                                    // Search filter
                                    if (!empty($_GET['search'])) {
                                        $search = $conn->real_escape_string($_GET['search']);
                                        $sql .= " AND (Description LIKE '%$search%' 
                                                    OR AnimalID LIKE '%$search%' 
                                                    OR TreatmentID LIKE '%$search%'
                                                    OR Name LIKE '%$search%'
                                                    OR Surname LIKE '%$search%'
                                                    OR treatment.`UserID(Veterinarian)` LIKE '%$search%')";
                                    }

                                    // Reset button → show all
                                    if (isset($_GET['reset'])) {
                                        $sql = "SELECT TreatmentID, treatment.`UserID(Veterinarian)` AS VetID, 
                                                Name , Surname,
                                                AnimalID, Date, Description
                                            FROM treatment 
                                            JOIN user ON treatment.`UserID(Veterinarian)` = user.UserID
                                            WHERE (treatment.Deleted = TRUE)";
                                    }

                                    $result = $conn->query($sql);

                                    if ($result && $result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row['TreatmentID'] . "</td>";
                                            echo "<td>" . $row['Name'] . " " . $row['Surname'] . " ({$row['VetID']})</td>";
                                            echo "<td>" . $row['AnimalID'] . "</td>";
                                            echo "<td>" . $row['Date'] . "</td>";
                                            echo "<td>" . $row['Description'] . "</td>";
                                            echo "<td><a href=\"../BE/restoreRecords.php?TreatmentID={$row['TreatmentID']}\"><button class =\"add-animal-btn\" onclick = \"return confirm('Are you sure you want to recover this record?');\">Restore</button></a></td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='7'>No treatments found</td></tr>";
                                    }
                                ?>
                            </tbody>
                        </table>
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