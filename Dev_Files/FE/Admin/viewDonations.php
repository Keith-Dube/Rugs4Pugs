<?php
    session_start();
    if (!(isset($_SESSION['username']) && $_SESSION['role'] == 'Admin')) {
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
        <title>R4P | Donations Management</title>
        <link rel="stylesheet" href="../../CSS/viewDons.css">
        <link rel="icon" href="../../Images/White Logo.PNG" type="image/x-icon">
    </head>
    <body>
        <!-- Sidebar Navigation -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <img src="../../Images/Orange Logo.PNG" alt="SPCA Logo" class ="logo-img">
                </div>
                <div class="sidebar-brand">Rugs For Pugs <?php echo "<p>{$_SESSION['role']}</p>"; ?></div>
            </div>
                
            <ul class="sidebar-nav">
                <li class="nav-item">
                    <a href="../Admin/AdminIndex.php" class="nav-link">
                        <div class="nav-icon">
                            <img src="../../Images/dash-chart-simple-solid-full.svg" class ="dash-icon-img">
                        </div>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../Admin/AnimalManagement.php" class="nav-link">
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
                <a href="../Admin/AdoptionManagement.php" class="nav-link">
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
                    <a href="../Admin/viewDonations.php" class="nav-link active">
                        <div class="nav-icon">
                            <img src="../../Images/dash-hand-holding-dollar-solid-full.svg" class ="dash-icon-img">
                        </div>
                        <span class="nav-text">Donations & Sponsors</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../Admin/userManagement.php" class="nav-link">
                        <div class="nav-icon">
                            <img src="../../Images/dash-users-solid-full.svg" class ="dash-icon-img">
                        </div>
                        <span class="nav-text">User Management</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../Admin/reports.php" class="nav-link">
                        <div class="nav-icon">
                            <img src="../../Images/dash-chart-pie-solid-full.svg" class ="dash-icon-img">
                        </div>
                        <span class="nav-text">Reports & Analytics</span>
                    </a>
                </li>
            </ul>
                
            <button class="toggle-sidebar">
                <img src="../../Images/circle-chevron-left-solid-full.svg" alt="exit" class="toggle-icon">
            </button>
        </div>


        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Header -->
            <div class="top-header">
                <div class="page-header">
                    <span class="header">Donations & Sponsors</span>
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

            <section class="dashboard-content">
                <div class="section-title">
                    <h2>Donations Overview</h2>
                </div>

            <!--Search and Filter-->
            <section class="filter-section">
              <div class="filter-header">
                  <h3>Filter Donations</h3>
                  <span id="results-count">
                      <?php 
                          $displayMsg = "Displaying All Donations";
                          if(!empty($_GET['search'])) {
                              $searchTerm = htmlspecialchars($_GET['search']);
                              $displayMsg = "Search Results for '$searchTerm'";
                          }
                          if(isset($_GET['apply'])) {
                            if (!empty($_GET['filterDonor'])) {
                              $displayMsg = "Displaying {$_GET['filterDonor']}'s donations";
                            }
                            if(!empty($_GET['filterDate'])) {
                              $dateFilter = $conn->real_escape_string($_GET['filterDate']);
                              switch ($dateFilter) {
                                  case "Day":
                                      $displayMsg .= " (Past Day)";
                                      break;
                                  case "Week":
                                      $displayMsg .= " (Past Week)";
                                      break;
                                  case "Month":
                                      $displayMsg .= " (Past Month)";
                                      break;
                                  case "Months":
                                      $displayMsg .= " (Past 6 Months)";
                                      break;
                                  case "Year":
                                      $displayMsg .= " (Past Year)";
                                      break;
                                  case "Years":
                                      $displayMsg .= " (Over 1 Year)";
                                      break;
                              }
                            } 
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
                              placeholder="Search by User ID, Date...">
                      </div>

                      <!--Severity Filter-->
                        <div class="filter-group">
                        <label for="filterDonor">Donor</label>
                          <select  name = "filterDonor" id="filterDonor">
                            <?php 
                                $donors = "SELECT Name, Surname, UserID FROM user";
                                $r = $conn->query($donors);
                                if($r->num_rows>0){
                                    echo "<option value=''>Any Donor</option>";
                                    while($row = $r->fetch_assoc()){
                                    echo "<option value = '{$row['UserID']}'>{$row['Name']} {$row['Surname']} {$row['UserID']}</option>";
                                    }
                                } 
                            ?>
                          </select>
                        </div> 
                      
                      <!-- Date filter -->
                      <div class="filter-group">
                        <label for="filterDate">Date</label>
                        <select name ="filterDate" id="filterDate" >
                          <option value="">All Time</option>
                          <option value="Day">Past Day</option>
                          <option value="Week">Past Week</option>
                          <option value="Month">Past Month</option>
                          <option value="Months">Past 6 Months</option>
                          <option value="Year">Past Year</option>
                          <option value="Years">Over 1 Year</option>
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


                <!--Table-->
                <section class="table-container" id="table-container">
                    <div class ="table-wrap">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th>Donation ID</th>
                                <th>Donor (User ID)</th>
                                <th>Amount (ZAR)</th>
                                <th>Date</th>
                                <th>Acknowledged</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    <tbody id ="tbody">
                    <?php
                        $acknowledged = isset($_POST['acknowledged']) ? 1 : 0;
                        if (isset($_POST['update'])) {
                            $donationID = $_POST['update'];
                            $updateSql = "UPDATE donation SET Acknowledged = $acknowledged WHERE DonationID = $donationID";
                            if ($conn->query($updateSql) == TRUE) {
                                echo "<script>alert('Donation acknowledged successfully.');</script>";
                            } else {
                                echo "<script>alert('Error updating donation.');</script>";
                            }
                        }

                        //build base query
                        $sql = "SELECT * FROM donation WHERE DonationID = DonationID ";
                        $paginationSql = "SELECT COUNT(*) AS total FROM donation WHERE DonationID = DonationID ";

                        // Apply search filter
                        if (!empty($_GET['search'])) {
                            $searchTerm = $conn->real_escape_string($_GET['search']);
                            $sql .= " AND (DonationID LIKE '%$searchTerm%' 
                                      OR `UserID(Donor)` LIKE '%$searchTerm%' 
                                      OR Date LIKE '%$searchTerm%')";
                            $paginationSql .= " AND (DonationID LIKE '%$searchTerm%'
                                        OR `UserID(Donor)` LIKE '%$searchTerm%' 
                                        OR Date LIKE '%$searchTerm%')";
                        }
                        // Apply donor filter
                        if(isset($_GET['apply'])) {
                            if (!empty($_GET['filterDonor'])) {
                                $donor = $conn->real_escape_string($_GET['filterDonor']);
                                $sql .= " AND `UserID(Donor)` = '$donor'";
                                $paginationSql .= " AND `UserID(Donor)` = '$donor'";
                            }
                            // Apply date filter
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
                        // Reset button → show all
                        if (isset($_GET['reset'])) {
                            $sql = "SELECT * FROM donation WHERE DonationID = DonationID ";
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

                        // Append LIMIT clause
                        $sql .= " ORDER BY Date DESC LIMIT $offset, $limit"; // Default:

                        $result = $conn->query($sql);

                        if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $row['DonationID'] . "</td>";
                                    echo "<td>" . $row['UserID(Donor)'] . "</td>";
                                    echo "<td> ZAR " . number_format($row['Amount'], 2) . "</td>";
                                    echo "<td>" . date('Y-m-d', strtotime($row['Date'])) . "</td>";
                                    echo "<td>" . ($row['Acknowledged'] ? 'Yes' : 'No') . "</td>";
                                    echo "<td><a href=\"viewDonations.php?id=" . $row['DonationID'] . "\" class=\"btn btn-primary\">Acknowledge</a></td>";
                                    echo "</tr>";
                                }
                                echo "</tr>";
                            echo "</table>";
                        } else {
                            echo "<tr><td colspan='6'>No donations found</td></tr>.";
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


        </main>

        
        
    </body>
</html>