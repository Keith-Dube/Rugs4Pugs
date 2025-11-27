<?php
  session_start();
  if (!(isset($_SESSION['username']) && $_SESSION['role'] == 'Admin')) {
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
        <title>SPCA User Management</title>
        <link rel="stylesheet" href="../../CSS/UserManagement.css">
        <link rel="icon" href="../../Images/White Logo.PNG" type="image/x-icon">
    </head>
    <body>
        <!-- Sidebar Navigation -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <img src="../../Images/Orange Logo.PNG" alt="SPCA Logo" class ="logo-img">
                </div>
                <div class="sidebar-brand">Rugs For Pugs<br>Admin</div>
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
                    <a href="../Admin/viewDonations.php" class="nav-link">
                        <div class="nav-icon">
                            <img src="../../Images/dash-hand-holding-dollar-solid-full.svg" class ="dash-icon-img">
                        </div>
                        <span class="nav-text">Donations & Sponsors</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../Admin/userManagement.php" class="nav-link active">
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

        
        <main class="main-content">
            <!-- Top Header -->
            <div class="top-header">
                <div class="page-header">
                    <span class="header">User Management</span>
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
                      <h2>User Overview</h2>
                  </div>
                  <div>
                      <a href = "registerStaff.php"><input type="button" class="add-staff-btn" name="add-animal" value="+ Add Staff"></a> 
                      <a href="userArchive.php"><input type="button" class="add-staff-btn" name="add-animal" value="User Archive"></a> 
                      <a href = "viewLogs.php"><input type="button" class="add-animal-btn" name="logs" value="View Logs"></a>
                  </div>
                </div>

                <!-- Search and Filter -->
                <section class="filter-section">
                    <div class="filter-header">
                        <h3>Filter Users</h3>
                        <span id="results-count">
                            <?php 
                                $displayMsg = "Displaying All Users";
                                if (!empty($_GET['filterRole'])) {
                                    $displayMsg = "Displaying {$_GET['filterRole']}s";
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
                                    placeholder="Search by name, user ID, role, email, phone ..." 
                                >
                            </div>
                            
                            <!-- Role filter -->
                            <div class="filter-group">
                            <label for="filterRole">Role</label>
                            <select id="filterRole" name="filterRole">
                                <option value="">Any Role</option>
                                <option value="Admin" >Admin</option>
                                <option value="Client" >Client</option>
                                <option value="Veterinarian" >Veterinarian</option>
                                <option value="Volunteer" >Volunteer</option>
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


                <!-- User Table Section -->
                <section class="table-container" id="table-container">
                    <div class="table-wrap">
                        <table class="user-table">
                            <thead>
                                <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Surname</th>
                                <th>Role</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th colspan="2" class="col-actions">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                <?php
                                    // Base query
                                    $sql = "SELECT * FROM user WHERE (Deleted = FALSE) ";    
                                    $paginationSql = "SELECT COUNT(*) AS total FROM user WHERE (Deleted = FALSE) ";
                                    // Apply filters if "Apply Filters" pressed
                                    if (isset($_GET['apply'])) {
                                        // Role filter
                                        if (!empty($_GET['filterRole'])) {
                                            $role = $conn->real_escape_string($_GET['filterRole']);
                                            $sql .= " AND Role = '$role'";
                                            $paginationSql .= " AND Role = '$role' ";
                                        }

                                    }
                                    // Search filter
                                    if (!empty($_GET['search'])) {
                                        $search = $conn->real_escape_string($_GET['search']);
                                        $sql .= " AND (Name LIKE '%$search%' 
                                                    OR Surname LIKE '%$search%' 
                                                    OR PhoneNumber LIKE '%$search%' 
                                                    OR Role LIKE '%$search%' 
                                                    OR UserID LIKE '%$search%' 
                                                    OR email LIKE '%$search%')";
                                        $paginationSql .= " AND (Name LIKE '%$search%'
                                                    OR Surname LIKE '%$search%' 
                                                    OR PhoneNumber LIKE '%$search%' 
                                                    OR Role LIKE '%$search%' 
                                                    OR UserID LIKE '%$search%' 
                                                    OR email LIKE '%$search%') ";
                                    }

                                    // Reset button → show all
                                    

                                    $limit = 15; // number of records per page
                                    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                                    if ($page < 1) $page = 1;

                                    $offset = ($page - 1) * $limit;

                                    // --- Count total records ---
                                    
                                    $resultCount = $conn->query($paginationSql);
                                    $rowCount = $resultCount->fetch_assoc();
                                    $totalRecords = $rowCount['total'];
                                    $totalPages = ceil($totalRecords / $limit);

                                    if (isset($_GET['reset'])) {
                                        $sql = "SELECT * FROM user WHERE (Deleted = FALSE)";
                                        $paginationSql = "SELECT COUNT(*) AS total FROM user WHERE (Deleted = FALSE)  ";

                                    }
                                    // Append LIMIT clause
                                    $sql .= " LIMIT $offset, 15";
                                    $result = $conn->query($sql);

                                    if ($result && $result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row['UserID'] . "</td>";
                                            echo "<td>" . $row['Name'] . "</td>";
                                            echo "<td>" . $row['Surname'] . "</td>";
                                            echo "<td>" . $row['Role'] . "</td>";
                                            echo "<td>" . $row['email']  . "</td>";
                                            echo "<td>" . $row['PhoneNumber'] . "</td>";
                                            echo "<td><a href=\"editUser.php?UserID={$row['UserID']}\" class=\"edit-btn\" id=\"edit-btn\">Edit</a></td>";
                                            echo "<td><a href=\"../../BE/deleteRecords.php?UserID={$row['UserID']}\" class=\"delete-btn\"><button class =\"delete-btn\" onclick = \"return confirm('Are you sure you want to delete this record?');\">Delete</button></a></td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='8'>No users found</td></tr>";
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