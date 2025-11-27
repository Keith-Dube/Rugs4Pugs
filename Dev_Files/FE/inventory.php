<?php 
    session_start();
    if (!(isset($_SESSION['username']) && ( $_SESSION['role'] == 'Veterinarian' || $_SESSION['role'] == 'Admin'))) {
      header("Location: loginForm.php");
      exit();
    } 
    require '../BE/connection.php';
    
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>R4P | Inventory</title>
  <link rel="stylesheet" href="../CSS/inv.css">
  <link rel="icon" href="../Images/White Logo.PNG" type="image/x-icon">
</head>
<body>

  <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <img src="../Images/Orange Logo.PNG" alt="SPCA Logo" class ="logo-img">
            </div>
            <div class="sidebar-brand">Rugs For Pugs <?php echo "<p>{$_SESSION['role']}</p>"; ?></div>
        </div>
        
        <ul class="sidebar-nav">
          <?php
            if ($_SESSION['role'] == 'Admin'){
              echo"<li class=\"nav-item\">
                <a href=\"../FE/Admin/AdminIndex.php\" class=\"nav-link \">
                    <div class=\"nav-icon\">
                        <img src=\"../Images/dash-chart-simple-solid-full.svg\" class =\"dash-icon-img\">
                    </div>
                    <span class=\"nav-text\">Dashboard</span>
                </a>
            </li>";
            }
          ?>
            
            <li class="nav-item">
                <a href="Admin/AnimalManagement.php" class="nav-link">
                    <div class="nav-icon">
                        <img src="../Images/dash-paw-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">View Animals</span>
                </a>
            </li>
           <?php   if ($_SESSION['role'] == 'Admin'){
              echo  "<li class=\"nav-item\">
                          <a href=\"../FE/Admin/kennelManagement.php\" class=\"nav-link\">
                              <div class=\"nav-icon\">
                                  <img src=\"../Images/home.png\" class =\"dash-icon-img\">
                              </div>
                              <span class=\"nav-text\">Kennel Management</span>
                          </a>
                      </li>";
              echo  "<li class=\"nav-item\">
                <a href=\"Admin/AdoptionManagement.php\" class=\"nav-link\">
                    <div class=\"nav-icon\">
                        <img src=\"../Images/stork.png\" class =\"dash-icon-img\">
                    </div>
                    <span class=\"nav-text\">Adoption Management</span>
                </a>
            </li>";
            }
          ?>
            <li class="nav-item">
                <a href="medicalRecords.php" class="nav-link">
                    <div class="nav-icon">
                        <img src="../Images/dash-kit-medical-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">Medical Records</span>
                </a>
            </li>
             <li class="nav-item">
                <a href="inventory.php" class="nav-link active">
                    <div class="nav-icon">
                        <img src="../Images/inventory.png" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">Inventory</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="CrueltyReportingDash.php" class="nav-link">
                    <div class="nav-icon">
                        <img src="../Images/dash-triangle-exclamation-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">Cruelty Reports</span>
                </a>
            </li>
            <?php 
              if ($_SESSION['role'] == 'Admin'){
                echo " <li class=\"nav-item\">
                <a href=\"Admin/viewDonations.php\" class=\"nav-link\">
                    <div class=\"nav-icon\">
                        <img src=\"../Images/dash-hand-holding-dollar-solid-full.svg\" class =\"dash-icon-img\">
                    </div>
                    <span class=\"nav-text\">Donations & Sponsors</span>
                </a>
            </li>
              
            
           
            <li class=\"nav-item\">
                <a href=\"Admin/userManagement.php\" class=\"nav-link\">
                    <div class=\"nav-icon\">
                        <img src=\"../Images/dash-users-solid-full.svg\" class =\"dash-icon-img\">
                    </div>
                    <span class=\"nav-text\">User Management</span>
                </a>
            </li>
            <li class=\"nav-item\">
                <a href=\"Admin/reports.php\" class=\"nav-link\">
                    <div class=\"nav-icon\">
                        <img src=\"../Images/dash-chart-pie-solid-full.svg\" class =\"dash-icon-img\">
                    </div>
                    <span class=\"nav-text\">Reports & Analytics</span>
                </a>
            </li>
            ";
          }
          ?>
        </ul>
        
        <button class="toggle-sidebar">
            <img src="../Images/circle-chevron-left-solid-full.svg" alt="exit" class="toggle-icon">
        </button>
    </div>




   <!-- Main Content -->
    <main class="main-content">

                <!-- Top Header -->
                <div class="top-header">
                    <div class="page-header">
                        <span class="header">Inventory</span>
                    </div>

                  
                    
                    <div class="user-menu">
                        <div class="user-info">
                                <div class="user-avatar"><?php echo "<p>" . strtoupper($_SESSION['name'])[0] . strtoupper($_SESSION['surname'])[0] . "</p>"; ?></div>
                            <div class="user-details">
                                <div class="user-name"><?= "<p> {$_SESSION['name']} {$_SESSION['surname']} </p>" ?> <?php echo "<p> {$_SESSION['username']} </p>"; ?></div>
                                <div class="user-role"><?php echo "<p>{$_SESSION['role']}</p>"; ?></div>
                            </div>
                        </div>
                        <a href = "../BE/logout.php">
                        <button class="logout-btn" onclick = "return confirm('Are you sure you want to logout?');">
                            <img src="../Images/right-from-bracket-solid-full.svg" alt="exit" class="exit-icon"/>
                        </button>
                        </a>
                    </div>
                </div>

                <div class="section-title">
                    <h2>Inventory Overview</h2>
                </div>
            
        <!-- Search and Filter -->
        <section class="filter-section">
        <div class="filter-header">
            <h3>Filter Inventory</h3>
            <span id="results-count">
                <?php 
                    $displayMsg = "Displaying All Items";
                    if (isset($_GET['filterCategory']) && $_GET['filterCategory'] != "All") {
                        $displayMsg = "Displaying {$_GET['filterCategory']} items";
                    }
                    if(isset($_GET['filterSpecies']) && $_GET['filterSpecies'] != "All") {
                        $species = $_GET['filterSpecies'];
                        $displayMsg .= " (Prescribed Animal Type: $species)";
                    }
                    echo $displayMsg;
                ?>
            </span>
        </div>
        
        
        <form method="GET">
            <div class="filter-grid">
            
                <div class="search-group">
                    <label for="searchInput">Search Inventory</label>
                    <input type="text" class="searchInput" name="search" id="searchInput" placeholder="Search by Name, Category, Description, Animal Type...">
                </div>

                <div class="filter-group">
                <label for="filterSpecies">Species</label>
                <select id="filterSpecies" name="filterSpecies">
                    <option value="All">All Species</option>
                    <option value="Dogs">Dog</option>
                    <option value="Cats">Cat</option>
                </select>
                </div>

                <div class="filter-group">
                <label for="filterCategory">Category</label>
                <select id="filterCategory" name="filterCategory"> 
                    <option value="All">All Categories</option>
                    <option value="Antibiotics">Antibiotics</option>
                    <option value="Dewormers">Dewormers</option>
                    <option value="Flea & Tick">Flea & Tick</option>
                    <option value="Food">Food</option>
                    <option value="Pain">Pain</option>
                    <option value="Vaccination">Vaccination</option>
                </select>
                </div>

                <div class="filter-actions">
                    <input type="submit" class="btn btn-primary" name="Apply" id="apply-filters" value="Apply Filters">
                    <input name = "reset" type="submit" class="btn btn-outline" id="reset-filters" value ="Clear Filters">
                </div>

            </div>
        </form>  
        </section>
            
            <section class="table-container">
            <table class="animal-table">
                <tr>
                    <th>Item ID</th>
                    <th>Item Name</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Prescribed Animal Type</th>
                    <th>Amount in Stock</th>
                    <th>Action</th>
                </tr>

                <?php 
                    $displayMsg = "Displaying All Items";
                    if (isset($_GET['filterCategory']) && $_GET['filterCategory'] != "All") {
                    $displayMsg = "Displaying {$_GET['filterCategory']} items";
                    }
                    // Build base query 
                    $sql = "SELECT * from inventory WHERE itemID = itemID ";
                    $paginationSql = "SELECT COUNT(*) AS Tots from inventory WHERE itemID = itemID ";
                    // Apply filters if form submitted
                    if (isset($_GET['Apply'])) {
                        // Species filter
                        if (isset($_GET['filterSpecies']) && $_GET['filterSpecies'] != "All") {
                            $species = $conn->real_escape_string($_GET['filterSpecies']);
                            $sql .= " AND prescribedAnimalType LIKE '%$species%'";
                            $paginationSql .= " AND prescribedAnimalType LIKE '%$species%'";
                            $displayMsg .= " (Prescribed Animal Type: $species)";
                        }
                        // Gender filter
                        if (isset($_GET['filterCategory']) && $_GET['filterCategory'] != "All") {
                            $status = $conn->real_escape_string($_GET['filterCategory']);
                            $sql .= " AND itemCategory = '$status'";
                            $paginationSql .= " AND itemCategory = '$status'";
                        }
                    }


                    // Search
                    if (isset($_GET['searchBtn'])) {
                        $search = $conn->real_escape_string($_GET['search']);
                        $sql .= " AND (itemName LIKE '%$search%' OR itemDescription LIKE '%$search%' OR itemCategory LIKE '%$search%' OR prescribedAnimalType LIKE '%$search%')";
                        $paginationSql .= " AND (itemName LIKE '%$search%' OR itemDescription LIKE '%$search%' OR itemCategory LIKE '%$search%' OR prescribedAnimalType LIKE '%$search%')";
                    }

                    if (isset($_GET['reset'])) {
                        $sql = "SELECT * from inventory WHERE itemID = itemID ";
                        $paginationSql = "SELECT COUNT(*) AS Tots from inventory WHERE itemID = itemID ";
                    }

                    $limit = 15; // number of records per page
                    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                    if ($page < 1) $page = 1;

                    $offset = ($page - 1) * $limit;

                    // --- Count total records ---
                    
                    $resultCount = $conn->query($paginationSql);
                    $rowCount = $resultCount->fetch_assoc();
                    $totalRecords = $rowCount['Tots'];
                    $totalPages = ceil($totalRecords / $limit);
                
                    // Append LIMIT clause
                    $sql .= " LIMIT $offset, $limit";
                    $res = $conn->query($sql);

                    if ($res == FALSE){
                        echo "<tr>There was an error retrieving this data.</tr>" . $conn->error;
                    } else{
                        if ($res->num_rows == 0){
                            echo "<tr><td colspan='6'>Inventory appears to be empty. Order more stock!</td></tr>";
                        } else{
                            while ($r = $res->fetch_assoc()){
                                echo "<tr>";
                                echo "<td>{$r['itemID']}</td>";
                                echo "<td>{$r['itemName']}</td>";
                                echo "<td>{$r['itemDescription']}</td>";
                                echo "<td>{$r['itemCategory']}</td>";
                                echo "<td>{$r['prescribedAnimalType']}</td>";
                                echo "<td>{$r['Amount']}</td>";
                                if ($_SESSION['role'] == 'Admin' || $_SESSION['role'] == 'Veterinarian') {
                                    echo "<td><a href='../BE/addInventory.php?itemID={$r['itemID']}' class='edit-btn'>Add Batch</a></td>";
                                } else {
                                echo "<td>-</td>";
                                }
                                echo "</tr>";
                            }
                        }    
                    }
                    $conn->close();
                ?>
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

            </section>

            <div class="archive">
                <p>NB: due to SPCA policy, medicine and food are ordered in batches of 100.</p>
            </div>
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

  
