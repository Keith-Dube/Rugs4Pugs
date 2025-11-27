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
        <title>Kennel Management</title>
        <link rel="stylesheet" href="../../CSS/Animals.css">
        <link rel="icon" href="../../Images/White Logo.PNG" type="image/x-icon">
    </head>
    <body>
        <!-- Sidebar Navigation -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <img src="../../Images/Orange Logo.PNG" alt="SPCA Logo" class ="logo-img">
                </div>
                <div class="sidebar-brand">Rugs For Pugs<?php echo "<p>{$_SESSION['role']}<p>"; ?></div>
            </div>
                
                  <ul class="sidebar-nav"> <!--start of nav-->
        <?php
            if ($_SESSION['role'] == "Admin"){   
                echo " <li class=\"nav-item\">
                            <a href=\"AdminIndex.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-chart-simple-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Dashboard</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"AnimalManagement.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-paw-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Animal Management</span>
                            </a>
                    </li>";
                  echo  "<li class=\"nav-item\">
                            <a href=\"kennelManagement.php\" class=\"nav-link active\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/home.png\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Kennel Management</span>
                            </a>
                        </li>";
                 echo  "<li class=\"nav-item\">
                            <a href=\"../Admin/AdoptionManagement.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/stork.png\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Adoption Management</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"../medicalRecords.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-kit-medical-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Medical Records</span>
                            </a>";

                echo "  <li>
                        <a href='../inventory.php' class=\"nav-link\"> 
                            <div class=\"nav-icon\">
                                    <img src=\"../../Images/inventory.png\" class =\"dash-icon-img\">
                            </div>
                            <span class=\"nav-text\">Inventory</span>
                        </a>
                    </li>";

                echo "</li>
                        <li class=\"nav-item\">
                            <a href=\"../CrueltyReportingDash.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-triangle-exclamation-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Cruelty Reports</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"viewDonations.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-hand-holding-dollar-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Donations & Sponsors</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"userManagement.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-users-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">User Management</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"reports.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-chart-pie-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Reports & Analytics</span>
                            </a>
                        </li>";
            }
        ?>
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
                        if($_SESSION['role'] == 'Admin') echo "<span class=\"header\">Kennel Management</span>";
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
                      <h2>Kennels Overview</h2>
                  </div>
                  <?php 
                    if($_SESSION['role'] == 'Admin'){
                        echo "<div>
                            <a href = \"addKennel.php\"><input type=\"button\" class=\"add-staff-btn\" name=\"add-animal\" value=\"+ Add Kennel\"></a> 
                        </div>";
                    }
                  ?>
                </div>
                <!-- Search and Filter -->
                <section class="filter-section">
                    <div class="filter-header">
                        <h3>Filter Kennels</h3>
                        <span id="results-count">
                            <?php 
                                $displayMsg = "Displaying All Kennels";
                                if (!empty($_GET['species'])) {
                                    $displayMsg = "Displaying Kennels for {$_GET['species']}s";
                                }
                                if (!empty($_GET['search'])) {
                                    $searchTerm = htmlspecialchars($_GET['search']);
                                    $displayMsg = "Search Results for '$searchTerm'";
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
                                    placeholder="Search by kenne type, kennel ID..." 
                                >
                            </div>
                            
                            <!-- Role filter -->
                            <div class="filter-group">
                            <label for="species">Kennel Type</label>
                            <select id="species" name = "species">
                                <option value="">All Species</option>
                                <option value="Dog">Dogs</option>
                                <option value="Cat">Cats</option>
                            </select>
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
                                <th>Kennel ID</th>
                                <th>Type</th>
                                <th colspan="2" id="col-actions" >Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                <?php

                                // Base query
                                $sql = "SELECT * FROM kennel WHERE (Deleted = FALSE) ";    
                                $paginationSql = "SELECT COUNT(*) AS total FROM kennel WHERE (Deleted = FALSE) ";
                                // Apply filters if "Apply Filters" pressed
                                if (isset($_GET['apply'])) {
                                    // Role filter
                                    if (!empty($_GET['species'])) {
                                        $species = $conn->real_escape_string($_GET['species']);
                                        $sql .= " AND Type = '$species'";
                                        $paginationSql .= " AND Type = '$species'";
                                    }

                                }
                                // Search filter
                                if (!empty($_GET['search'])) {
                                    $search = $conn->real_escape_string($_GET['search']);
                                    $sql .= " AND (Type LIKE '%$search%' OR KennelID LIKE '%$search%')";
                                    $paginationSql .= " AND (Type LIKE '%$search%' OR KennelID LIKE '%$search%')";
                                }

                                // Reset button → show all
                                if (isset($_GET['reset'])) {
                                    $sql = "SELECT * FROM kennel WHERE (Deleted = FALSE)";
                                    $paginationSql = "SELECT COUNT(*) AS total FROM kennel WHERE (Deleted = FALSE) ";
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
                                    $sql .= " ORDER BY KennelID ASC LIMIT $offset, $limit";

                                    $result = $conn->query($sql);
                                    if ($result && $result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row['KennelID'] . "</td>";
                                            echo "<td>" . $row['Type'] . "</td>";
                                            if ($_SESSION['role'] == 'Admin') {
                                                echo "<td><a href=\"updateKennel.php\" class=\"edit-btn\" id = \"edit-btn\"><button class =\"edit-btn\" onclick = \"return confirm('Are you sure you want to edit this record?');\">Edit</button></a></td>";
                                                echo "<td><a href=\"../../BE/deleteRecords.php\" class=\"delete-btn\"><button class =\"delete-btn\" onclick = \"return confirm('Are you sure you want to delete this record?');\">Delete</button></a></td>";
                                            }
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4'>No kennels found</td></tr>";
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