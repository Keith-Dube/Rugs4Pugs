<?php
session_start();
if (!(isset($_SESSION['role']) && ($_SESSION['role'] == 'Admin'))) {
    header("Location: ../loginForm.php");
    exit();
  } 
  require '../../BE/connection.php';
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
        <title>R4P | Adoption Management</title>
        <link rel="stylesheet" href="../../CSS/Animals.css">
          <link rel="icon" href="../Images/White Logo.PNG" type="image/x-icon">
    </head>
    <body>
        <!-- Sidebar Navigation -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <img src="../../Images/Orange Logo.PNG" alt="SPCA Logo" class ="logo-img">
                </div>
                <div class="sidebar-brand">Rugs For Pugs <?php echo "<p>{$_SESSION['role']}<p>"; ?></div>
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
                            <a href="AnimalManagement.php" class="nav-link ">
                                <div class="nav-icon">
                                    <img src="../../Images/dash-paw-solid-full.svg" class ="dash-icon-img">
                                </div>
                                <span class="nav-text">Animal Management</span>
                            </a>
                    </li>
                    <li class="nav-item">
                            <a href="../Admin/kennelManagement.php" class="nav-link">
                                <div class="nav-icon">
                                    <img src="../../Images/home.png" class ="dash-icon-img">
                                </div>
                                <span class="nav-text">Kennel Management</span>
                            </a>
                        </li>
                    <li class="nav-item">
                        <a href="../Admin/AdoptionManagement.php" class="nav-link active">
                            <div class="nav-icon">
                                <img src="../../Images/stork.png" class ="dash-icon-img">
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

        
        <main class="main-content">
            <!-- Top Header -->
            <div class="top-header">
                <div class="page-header">
                    <?php 
                        if($_SESSION['role'] == 'Admin') echo "<span class=\"header\">Adoption Management</span>";
                        else echo "<span class=\"header\">View Animals</span>";
                    ?>
                </div>
                <div class="user-menu">
                    <div class="user-info">
                        <div class="user-avatar"><?php echo "<p>" . strtoupper($_SESSION['name'])[0] . strtoupper($_SESSION['surname'])[0] . "</p>"; ?></div>
                        <div class="user-details">
                            <div class="user-name"><?= "<p> {$_SESSION['name']} {$_SESSION['surname']} </p>" ?> <?php echo "<p> {$_SESSION['username']} </p>"; ?></div>
                            <div class="user-role"><?php echo "<p>{$_SESSION['role']}</p>"; ?></div>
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
                <div class="overview-buttons">
                  <div class="section-title">
                      <h2>Adoptions Overview</h2>
                  </div>
                </div>
                <!-- Search and Filter -->
                <section class="filter-section">
                    <div class="filter-header">
                        <h3>Filter Adoptions</h3>
                        <span id="results-count">
                            <?php 
                                $displayMsg = "Displaying All Adoption Records";
                                if (!empty($_GET['species'])) {
                                    $displayMsg = "Displaying Records for {$_GET['species']}s";
                                }
                                if (!empty($_GET['search'])) {
                                    $searchTerm = htmlspecialchars($_GET['search']);
                                    $displayMsg = "Search Results for '$searchTerm'";
                                }

                                // Apply filters if "Apply Filters" pressed
                                if (isset($_GET['apply'])) {
                                    // Age filter
                                    if (!empty($_GET['status'])) {
                                        $statusFilter = $_GET['status'];
                                        $displayMsg .= " (Status: $statusFilter)";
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
                                  }

                                echo $displayMsg;
                            ?>
                        </span>
                    </div>

                    <form method="get" name = "myForm" id="myForm">
                        <div class="filter-grid">
                            <!-- Search -->
                            <div class="search-group">
                                <label for="search">Search</label>
                                <input type="text" 
                                    class="searchInput" 
                                    name="search" 
                                    placeholder="Search by user ID(Client), animal ID, date" 
                                >
                            </div>
                            
                            <!-- Role filter -->
                            <div class="filter-group">
                            <label for="species">Species</label>
                            <select id="species" name = "species">
                                <option value="">All Species</option>
                                <option value="Dog">Dogs</option>
                                <option value="Cat">Cats</option>
                            </select>
                            </div>

                            <div class="filter-group">
                            <label for="status">Status</label>
                            <select id="status" name = "status">
                                <option value="">Any</option>
                                <option value="Pending">Pending</option>
                                <option value="Accepted">Accepted</option>
                                <option value="Rejected">Rejected</option>
                            </select>
                            </div>

                            <div class="filter-group">
                                <label for="filterDate">Date</label>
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
                        </div>
                        <!-- Actions -->
                        <div class="filter-actions">
                            <input type="submit" class="btn btn-primary" name="apply" value="Apply Filters">
                            <input type="submit" class="btn btn-outline" name="reset" value="Reset Filters">
                        </div>
                    </form>  
                </section>


                <!-- User Table Section -->
                <section class="table-container" id="table-container">
                    <div class="table-wrap">
                        <table class="user-table">
                            <thead>
                                <tr>
                                <th>Record ID</th>
                                <th>Client ID</th>
                                <th>Animal ID</th>
                                <th>Date</th>
                                <th colspan="2">Status</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                <?php

                                // Base query
                                $sql = "SELECT * FROM adoptionrecord WHERE AdoptionRecordID IS NOT NULL ";    
                                $paginationSql = "SELECT COUNT(*) AS total FROM adoptionrecord WHERE AdoptionRecordID IS NOT NULL ";
                                // Apply filters if "Apply Filters" pressed
                                if (isset($_GET['apply'])) {
                                    // Role filter
                                    if (!empty($_GET['species'])) {
                                        $species = $conn->real_escape_string($_GET['species']);
                                        $sql .= " AND AnimalID LIKE '$species%'";
                                        $paginationSql .= " AND AnimalID LIKE '$species%'";
                                    }

                                    // Breed filter
                                    if (!empty($_GET['status'])) {
                                        $status = $conn->real_escape_string($_GET['status']);
                                        $sql .= " AND Status = '$status'";
                                        $paginationSql .= " AND Status = '$status'";
                                    }

                                    if(!empty($_GET['filterDate'])) {
                                        $dateFilter = $conn->real_escape_string($_GET['filterDate']);
                                        $now = "now()";
                                        switch ($dateFilter) {
                                        case "Day":
                                            $sql .= " AND timestampdiff(DAY,Date,$now) < 1 ";
                                            $paginationSql .= " AND timestampdiff(DAY,Date,$now) < 1 ";
                                            break;
                                        case "Week":
                                            $sql .= " AND timestampdiff(WEEK,Date,$now) < 1 ";
                                            $paginationSql .= " AND timestampdiff(WEEK,Date,$now) < 1 ";
                                            break;
                                        case "Month":
                                            $sql .= " AND timestampdiff(MONTH,Date,$now) < 1 ";
                                            $paginationSql .= " AND timestampdiff(MONTH,Date,$now) < 1 ";
                                            break;
                                        case "Months":
                                            $sql .= " AND timestampdiff(MONTH,Date,$now) < 7 ";
                                            $paginationSql .= " AND timestampdiff(MONTH,Date,$now) < 7 ";
                                            break;
                                        case "Year":
                                            $sql .= " AND timestampdiff(YEAR,Date,$now) < 1 ";
                                            $paginationSql .= " AND timestampdiff(YEAR,Date,$now) < 1 ";
                                            break;
                                        case "Years":
                                            $sql .= " AND timestampdiff(YEAR,Date,$now) >+ 1 ";
                                            $paginationSql .= " AND timestampdiff(YEAR,Date,$now) >+ 1 ";
                                            break;
                                        }
                                    }
                                }
                                // Search filter
                                if (!empty($_GET['search'])) {
                                    $search = $conn->real_escape_string($_GET['search']);
                                    $sql .= " AND (`UserID(Client)` LIKE '%$search%' OR Status LIKE '%$search%' OR AnimalID LIKE '%$search%' OR Date LIKE '%$search%')";
                                    $paginationSql .= " AND (`UserID(Client)` LIKE '%$search%' OR Status LIKE '%$search%' OR AnimalID LIKE '%$search%' OR Date LIKE '%$search%')";
                                }

                                // Reset button → show all
                                if (isset($_GET['reset'])) {
                                    $sql = "SELECT * FROM adoptionrecord WHERE AdoptionRecordID IS NOT NULL ";
                                    $paginationSql = "SELECT COUNT(*) AS total FROM adoptionrecord WHERE AdoptionRecordID IS NOT NULL ";

                                }

                                 $limit = 15; // number of records per page
                                    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                                    if ($page < 1) $page = 1;

                                    $offset = ($page - 1) * $limit;

                                    // --- Count total records ---
                                    
                                    $resultCount = $conn->query($paginationSql);
                                    $rowCount = $resultCount->fetch_assoc();
                                    $totalRecords = $rowCount['total'];
                                    $totalPages = ceil($totalRecords / $limit);

                                    // --- Append LIMIT and OFFSET to main query ---
                                    $sql .= " ORDER BY Date DESC LIMIT $limit OFFSET $offset";

                                    $result = $conn->query($sql);
                                    if ($result && $result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row['AdoptionRecordID'] . "</td>";
                                            echo "<td>" . $row['UserID(Client)'] . "</td>";
                                            echo "<td>" . $row['AnimalID'] . "</td>";
                                            echo "<td>" . $row['Date'] . "</td>";
                                            if ($row['Status'] == 'Pending') {
                                                echo "<td><a href=\"../../BE/adopt.php?RecordID={$row['AdoptionRecordID']}\" class=\"edit-btn\" id = \"edit-btn\"><button class =\"edit-btn\" onclick = \"return confirm('Are you sure you want to approve this adoption?');\">Approve</button></a></td>";
                                                echo "<td><a href=\"../../BE/reject.php?RecordID={$row['AdoptionRecordID']}\" class=\"delete-btn\"><button class =\"delete-btn\" onclick = \"return confirm('Are you sure you want to reject this adoption?');\">Reject</button></a></td>";
                                            }
                                            else{
                                                echo "<td colspan=\"2\">" . $row['Status'] . "</td>";
                                            }
                                            echo "</tr>";
                                        }
                                    } else {
                                         echo "<tr><td colspan='6'>No adoption records found</td></tr>";
                                    }
                                    $conn->close();
                                ?>

                            </tbody>
                        </table>
                        <div class="page-info">
                                    <?php
                                        if ($totalPages == 0) {
                                            $totalPages = 1; // Ensure at least one page is shown
                                        }
                                      echo "Showing $page of $totalPages";
                                    ?>
                            </div>
                          
                            <div class="pagination">
                            <?php
                                // --- Pagination Settings ---

                            // --- Pagination Links ---
                                if ($page > 1) {
                                   echo "<a class = \"btn-pagination\" href='?page=1'>&laquo; First</a> ";
                                    echo "<a class=\"btn-pagination\" href='?page=" . ($page - 1) . "'>Prev</a> ";
                                }

                                $maxLinks = 5;
                                $start = max(1, $page - floor($maxLinks / 2));
                                $end = min($totalPages, $start + $maxLinks - 1);

                                if ($end - $start + 1 < $maxLinks) {
                                  $start = max(1, $end - $maxLinks + 1);
                                }

                                for ($i = $start; $i <= $end; $i++) {
                                    if ($i == $page) {
                                        echo "<a class =\"btn-pagination-active\">$i</a> ";
                                    } else {
                                        echo "<a class =\"btn-pagination\" href='?page=$i'>$i</a> ";
                                    }
                                }

                                if ($page < $totalPages) {
                                    echo "<a class=\"btn-pagination\" href='?page=" . ($page + 1) . "'>Next</a>";
                                    echo "<a class = \"btn-pagination\" href='?page=$totalPages'>Last &raquo;</a>";
                                }
                                ?>
                            </div>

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