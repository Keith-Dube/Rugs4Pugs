<?php
    session_start();
    if (!(isset($_SESSION['username']) && ($_SESSION['role'] == 'Client'))) {
      header("Location: ../loginForm.php");
      exit();
    } 
    include '../../BE/connection.php';

    $sql = "SELECT 
            a.AnimalID,
            a.Name,
            a.Breed,
            a.Image,
            a.Age,
            ar.AdoptionRecordID,
            ar.Date,
            ar.Status,
            SUM(CASE WHEN ar.Status = 'Pending' THEN 1 ELSE 0 END) AS Pending,
            SUM(CASE WHEN ar.Status = 'Approved' THEN 1 ELSE 0 END) AS Approved,
            SUM(CASE WHEN ar.Status = 'Rejected' THEN 1 ELSE 0 END) AS Rejected
            FROM animal a
            JOIN adoptionrecord ar ON a.AnimalID = ar.AnimalID
            WHERE ar.`UserID(Client)` = '{$_SESSION['username']}' ";
    

    $applicationsSQL = "SELECT 
                        SUM(CASE WHEN ar.Status = 'Pending' THEN 1 ELSE 0 END) AS Pending,
                        SUM(CASE WHEN ar.Status = 'Approved' THEN 1 ELSE 0 END) AS Approved,
                        SUM(CASE WHEN ar.Status = 'Rejected' THEN 1 ELSE 0 END) AS Rejected,
                        COUNT(*) AS Total
                        FROM adoptionrecord ar
                        JOIN user u ON u.UserID = ar.`UserID(Client)`
                        WHERE u.UserID = '{$_SESSION['username']}' ";


    $paginationSql = "SELECT ar.AnimalID, Species AS animal, COUNT(*) AS total
                        FROM adoptionrecord ar
                        JOIN user u ON u.UserID = ar.`UserID(Client)` JOIN animal ON ar.AnimalID = animal.AnimalID
                        WHERE u.UserID = '{$_SESSION['username']}' ";

    //pass filters
    if(isset($_GET['apply'])){
        if(!empty($_GET['status'])){
            $status = $conn->real_escape_string($_GET['status']);
            $paginationSql .= " AND Status = '$status'";
            $sql .= " AND Status = '$status'";
        }
        if(!empty($_GET['species'])){
            $species = $conn->real_escape_string($_GET['species']);
            $paginationSql .= " AND Species = '$species'";
            $sql .= " AND Species = '$species'";
        }
        if (!empty($_GET['date'])) {
            $dateFilter = $conn->real_escape_string($_GET['date']);
            $now = "now()";
            switch ($dateFilter) {
            case "week":
                $paginationSql .= " AND timestampdiff(WEEK,Date,$now) < 1 ";
                $sql .= " AND timestampdiff(WEEK,Date,$now) < 1 ";
                break;
            case "month":
                $paginationSql .= " AND timestampdiff(MONTH,Date,$now) < 1 ";
                $sql .= " AND timestampdiff(MONTH,Date,$now) < 1 ";
                break;
            case "quarter":
                $paginationSql .= " AND timestampdiff(MONTH,Date,$now) < 7 ";
                $sql .= " AND timestampdiff(MONTH,Date,$now) < 7 ";
                break;
            case "year":
                $paginationSql .= " AND timestampdiff(YEAR,Date,$now) < 1 ";
                $sql .= " AND timestampdiff(YEAR,Date,$now) < 1 ";
                break;
            }
        }
    }
    

    if (isset($_GET['reset'])) {
            $sql = "SELECT 
            a.AnimalID,
            a.Name,
            a.Breed,
            a.Image,
            a.Age,
            ar.AdoptionRecordID,
            ar.Date,
            ar.Status,
            SUM(CASE WHEN ar.Status = 'Pending' THEN 1 ELSE 0 END) AS Pending,
            SUM(CASE WHEN ar.Status = 'Approved' THEN 1 ELSE 0 END) AS Approved,
            SUM(CASE WHEN ar.Status = 'Rejected' THEN 1 ELSE 0 END) AS Rejected
            FROM animal a
            JOIN adoptionrecord ar ON a.AnimalID = ar.AnimalID
            WHERE ar.`UserID(Client)` = '{$_SESSION['username']}' ";
    

    $applicationsSQL = "SELECT 
                        SUM(CASE WHEN ar.Status = 'Pending' THEN 1 ELSE 0 END) AS Pending,
                        SUM(CASE WHEN ar.Status = 'Approved' THEN 1 ELSE 0 END) AS Approved,
                        SUM(CASE WHEN ar.Status = 'Rejected' THEN 1 ELSE 0 END) AS Rejected,
                        COUNT(*) AS Total
                        FROM adoptionrecord ar
                        JOIN user u ON u.UserID = ar.`UserID(Client)`
                        WHERE u.UserID = '{$_SESSION['username']}' ";
    }

    $limit = 3; // number of records per page
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;

    $offset = ($page - 1) * $limit;

    // --- Count total records ---
    
    $resultCount = $conn->query($paginationSql);
    $rowCount = $resultCount->fetch_assoc();
    $totalRecords = $rowCount['total'];
    $totalPages = ceil($totalRecords / $limit);
    $sql .= " GROUP BY a.AnimalID, a.Name, a.Breed, a.Image, a.Age LIMIT $offset, $limit";
    $applicationsSQL .= " GROUP BY u.UserID LIMIT $offset, $limit";

    $applications = $conn->query($sql);
    $result = $conn->query($applicationsSQL);
    $profile = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rugs4Pugs - My Applications</title>
    <link rel="stylesheet" href="../../CSS/Applications.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo-and-name">
                <div class="logo">
                    <img src="../../Images/Orange Logo.PNG" alt="SPCA Logo" class="logo-img">
                </div>
                <div class="navbar-brand">Rugs4Pugs</div>
            </div>
            
            <ul class="navbar-nav">
                <li><a href="../Client/Post-LogIn.php">Dashboard</a></li>
                <li><a href="../Client/Adoptions.php" >Adopt</a></li>
                <li><a href="../Client/Applications.php" class="active">My Applications</a></li>
                <li><a href="../Client/Donations.php">Donations</a></li>
                <li><a href="../Client/Profile.php">Profile</a></li>
                <li><a href="../../BE/logout.php" class="logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Title -->
        <div class="section-title">
            <h2>My Adoption Applications</h2>
            <p>Track the status of your animal adoption applications</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-icon" style="background-color: rgba(255, 193, 7, 0.2); color: var(--warning);">
                    <img src="../../Images/clock-solid-full.svg" class ="stat-icon-img">
                </div>
                <div class="stat-value"><?=$profile['Pending'] ?? 0;?></div>
                <div class="stat-label">Pending Applications</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background-color: rgba(40, 167, 69, 0.2); color: var(--success);">
                    <img src="../../Images/circle-check-solid-full.svg" class ="stat-icon-img">
                </div>
                <div class="stat-value"><?=$profile['Approved'] ?? 0;?></div>
                <div class="stat-label">Approved Applications</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background-color: rgba(220, 53, 69, 0.2); color: var(--critical-color);">
                    <img src="../../Images/circle-xmark-solid-full.svg" class ="stat-icon-img">
                </div>
                <div class="stat-value"><?=$profile['Rejected'] ?? 0;?></div>
                <div class="stat-label">Rejected Applications</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background-color: rgba(65, 105, 225, 0.2); color: var(--primary-color);">
                    <img src="../../Images/paw-solid-full .svg" class ="stat-icon-img">
                </div>
                <div class="stat-value"><?=$profile['Total'] ?? 0;?></div>
                <div class="stat-label">Total Applications</div>
            </div>
        </div>

        <!-- Filter Section -->
        <form method="GET">
        <section class="filter-section">
            <div class="filter-header">
                <h3>Filter Applications</h3>
                <span id="results-count">
                    <?php
                        $msg = "Displaying All Adoption Applications";
                        if(isset($_GET['apply'])){
                            if(!empty($_GET['status'])){
                                $status = $conn->real_escape_string($_GET['status']);
                                $msg .= " (Status: $status)";
                            }
                            if(!empty($_GET['species'])){
                                $species = $conn->real_escape_string($_GET['species']);
                                $msg .= " (Species: $species)";
                            }
                            if (!empty($_GET['date'])) {
                                $dateFilter = $conn->real_escape_string($_GET['date']);
                                $t = " (Past";
                                switch ($dateFilter) {
                                case "week":
                                    $t .= " week";
                                    break;
                                case "month":
                                    $t .= " month";
                                    break;
                                case "quarter":
                                    $t .= " 3 months";
                                    break;
                                case "year":
                                    $t .= " year";
                                    break;
                                }
                                $msg .= $t.")";
                            }
                        }
                        echo $msg;
                    ?>
                </span>
            </div>
            
            <div class="filter-grid">
                <div class="filter-group">
                    <label for="status">Status</label>
                    <select id="status" name = "status">
                        <option value="">All Statuses</option>
                        <option value="Pending">Pending</option>
                        <option value="Approved">Approved</option>
                        <option value="Rejected">Rejected</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="species">Species</label>
                    <select id="species" name = "species">
                        <option value="">All Species</option>
                        <option value="Dog">Dogs</option>
                        <option value="Cat">Cats</option>
                        <option value="Other">Other Animals</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="date">Date Submitted</label>
                    <select id="date" name = "date">
                        <option value="">Any Date</option>
                        <option value="week">This Week</option>
                        <option value="month">This Month</option>
                        <option value="quarter">Last 3 Months</option>
                        <option value="year">Past Year</option>
                    </select>
                </div>
            </div>
            
            <div class="filter-actions">
                <input type ="submit" name = "apply" class="btn btn-primary" id="apply-filters" value = "Apply Filters">
                <input type ="submit" name = "reset"class="btn btn-outline" id="reset-filters" value ="Reset Filters">
            </div>
        </section>
        </form>

        <!-- Applications Table -->
        <section class="applications-container">
            <table class="applications-table">
                <thead>
                    <tr>
                        <th>Animal</th>
                        <th>Date Applied</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php   
                        if ($applications->num_rows == 0) echo "<tr><td colspan=\"4\">No adoption records found</td><tr>";
                        while ($record = $applications->fetch_assoc()) {
                            echo "<tr>
                                    <td>
                                        <div class=\"animal-info\">
                                            <div class=\"animal-image\"
                                                <img src=\"../../AnimalImages/{$record['Image']}\" alt=\"{$record['Name']}\">
                                            </div>
                                            <div class=\"animal-details\">
                                                <h4>{$record['Name']}</h4>
                                                <p>{$record['Breed']} • {$record['Age']}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>".Date('Y-m-d', strtotime($record['Date']))."</td>
                                    <td><span class\"status-badge status-pending\">{$record['Status']}</td>";
                                if ($record['Status'] == 'Pending') {
                                    echo "<td>
                                            <a href=\"../../BE/apply.php?id={$record['AdoptionRecordID']}&AnimalID={$record['AnimalID']}\"><button class=\"action-btn withdraw-btn\" onclick=\"confirm('Are you sure you want to withdraw?');\"><span style=\"color: #E63946;\">x</span> Withdraw</button></a>
                                          </td>";
                                } else echo "<td></td>";
                                echo "</tr>";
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
            
        </section>
    </div>

    <!-- Footer -->
    <!-- Footer -->
    <footer>
      <div class="footer-container">
        <div class="footer-col">
            <h3>Makhanda SPCA</h3>
            <p>Protecting Animals. Inspiring Compassion.</p>
            <div class="social-icons">
                <a href="#"><img src="../../Images/x-twitter-brands-solid-full.svg" class ="social-icon-img"></a>
                <a href="#"><img src="../../Images/instagram-brands-solid-full.svg" class ="social-icon-img"></a>
                <a href="#"><img src="../../Images/youtube-brands-solid-full.svg" class ="social-icon-img"></a>
                <a href="#"><img src="../../Images/tiktok-brands-solid-full.svg" class ="social-icon-img"></a>
                <a href="#"><img src="../../Images/linkedin-brands-solid-full.svg" class ="social-icon-img"></a>
            </div>
        </div>
          
        <div class="footer-col">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="../index.php">Home</a></li>
                <li><a href="../About.html">About Us</a></li>
                <li><a href="../index.php#services">Services</a></li>
                <li><a href="Adoptions.php">Adoptable Pets</a></li>
                <li><a href="../CrueltyReportingClient.html">Report Cruelty</a></li>
                <li><a href="../communityEngagement(client).php#volunteer-application">Volunteer</a></li>
            </ul>
        </div>
          
        <div class="footer-col">
          <h3>Contact Us</h3>
          <div class="cont-icons"></div>
          <p><img src="../../Images/location-dot-solid-full.svg" class ="cont-icon-img"> 123 Animal Way, Makhanda, 6139</p>
          <p><img src="../../Images/phone-solid-full.svg" class ="cont-icon-img"> (046) 123-4567</p>
          <p><img src="../../Images/envelope-solid-full.svg" class ="cont-icon-img"> info@makhandaspca.org.za</p>
        </div>

          
        <div class="footer-col">
          <h3>Opening Hours</h3>
          <p>Monday - Friday: 9:00 AM - 5:00 PM</p>
          <p>Saturday: 10:00 AM - 4:00 PM</p>
          <p>Sunday: Closed</p>
          <p>Emergency services available 24/7</p>
        </div>
      </div>
      
      <div class="copyright">
          <p>&copy; 2023 Makhanda SPCA. All rights reserved.</p>
      </div>
    </footer>
</body>
</html>