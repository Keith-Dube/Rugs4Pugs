 <?php 
    session_start();
    if (!(isset($_SESSION['username']) && ($_SESSION['role'] == 'Client'))) {
      header("Location: ../loginForm.php");
      exit();
    } 
    include '../../BE/connection.php';

    $success = $_GET['success'] ?? '';
    $error = $_GET['error'] ?? '';
    
    if (!empty($success)) {
        echo "<script>alert('". htmlspecialchars($success) ."')</script>";
    } else if (!empty($error)) {
        echo "<script>alert('". htmlspecialchars($error) ."')</script>";
    }

 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rugs4Pugs - Dashboard</title>
    <link rel = "stylesheet"  href="../../CSS/Post-Login.css">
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
                <li><a href="../Client/Post-LogIn.php" class="active">Dashboard</a></li>
                <li><a href="../Client/Adoptions.php">Adopt</a></li>
                <li><a href="../Client/Applications.php">My Applications</a></li>
                <li><a href="../Client/Donations.php">Donations</a></li>
                <li><a href="../Client/Profile.php">Profile</a></li>
                <li><a href="../../BE/logout.php" class="logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Welcome Banner -->
        <section class="welcome-banner">
            <h2>Welcome back, <?php echo $_SESSION['name']; ?>!</h2>
            <p>Thank you for supporting animal welfare in our community. Here's your current activity summary.</p>
            
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-value">
                        <?php 
                            $pending_adoptions = "SELECT COUNT(*) AS count FROM adoptionrecord WHERE `UserID(Client)` = '{$_SESSION['username']}' AND Status = 'Pending'";
                            $res = $conn->query($pending_adoptions);
                            $row = $res->fetch_assoc();
                            echo $row['count'] ?? 0;
                        ?>
                    </div>
                    <div class="stat-label">Applications in Progress</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">
                        <?php 
                            $donations = "SELECT SUM(Amount) AS total FROM donation WHERE `UserID(Donor)` = '{$_SESSION['username']}'";
                            $res = $conn->query($donations);
                            $row = $res->fetch_assoc();
                            echo "R ".number_format($row['total'] ?? 0,2);
                        ?>
                    </div>
                    <div class="stat-label">Total Donations</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">
                        <?php 
                            $volunteer_hours = "SELECT SUM(`Duration(hours)`) AS total FROM interaction WHERE `UserID(Volunteer)` = '{$_SESSION['username']}'";
                            $res = $conn->query($volunteer_hours);
                            $row = $res->fetch_assoc();
                            echo $row['total'] ?? 0;
                        ?>
                    </div>
                    <div class="stat-label">Volunteer Hours</div>
                </div>
            </div>
        </section>

        <!-- Quick Links Section -->
        <section class="section">
            <div class="section-title">
                <h2>Quick Actions</h2>
            </div>
            
            <div class="quick-links">
                <a href="Adoptions.php#animals-container" class="quick-link"><div class="quick-link-card">
                    <div class="quick-link-icon">
                        <img src="../../Images/paw-solid-full .svg" class ="quick-link-icon-img">
                    </div>
                    <h3>Browse Animals</h3>
                    <p>View all animals available for adoption</p>
                </div></a>
                
                <a href="../Client/Applications.php" class="quick-link"><div class="quick-link-card">
                    <div class="quick-link-icon">
                        <img src="../../Images/file-solid-full.svg" class ="quick-link-icon-img">
                    </div>
                    <h3>My Applications</h3>
                    <p>Check the status of your adoption applications</p>
                </div></a>
                
                <a href="../Client/Donations.php" class="quick-link"><div class="quick-link-card">
                    <div class="quick-link-icon">
                        <img src="../../Images/hand-holding-dollar-solid-full.svg" class ="quick-link-icon-img">
                    </div>
                    <h3>Donation History</h3>
                    <p>View your past donations and download receipts</p>
                </div></a>
                <!--We need an if statement here Or is there a volunteering page leading to applying or logging in -->
                <a href="../communityEngagement(client).php#volunteer-application" class="quick-link"><div class="quick-link-card">
                    <div class="quick-link-icon">
                        <img src="../../Images/handshake-angle-solid-full.svg" class ="quick-link-icon-img">
                    </div>
                    <h3>Volunteer Opportunities</h3>
                    <p>Find ways to help animals in need by lending you time</p>
                </div></a>
            </div>
        </section>

        

        <!-- My Applications Section -->
        <section class="section">
            <div class="section-title">
                <h2>Notifications</h2>
                <span id = "results-count">
                    <?php 
                        $displayMsg = "Displaying All Notifications";
                        if (!empty($_GET['title'])) {
                            $displayMsg = "Displaying {$_GET['title']} Notifications";
                        }
                        if (!empty($_GET['search'])) {
                            $searchTerm = htmlspecialchars($_GET['search']);
                            $displayMsg = "Search Results for '$searchTerm'";
                        }
                        if (!empty($_GET['filterOpened'])) {
                            $status = htmlspecialchars($_GET['filterOpened']);
                            $displayMsg .= " (Opened: $status)";
                        }
                        if(!empty($_GET['filterDate'])) {
                            $dateFilter = htmlspecialchars($_GET['filterDate']);
                            switch ($dateFilter) {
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
                                    placeholder="Search by title, message, sender ID, date..." 
                                >
                            </div>


                            <div class="filter-group">
                                <label for="filterDate">Time</label>
                                <select name ="filterDate" id="filterDate" >
                                    <option value="">Any Time</option>
                                    <option value="Day">Past Day</option>
                                    <option value="Week">Past Week</option>
                                    <option value="Month">Past Month</option>
                                    <option value="Months">Past 6 Months</option>
                                    <option value="Year">Past Year</option>
                                    <option value="Years">Over 1 Year</option>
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
            
            <table class="applications-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Message</th>
                        <th>Sender
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT NotificationID Title, Message, Date, Sender FROM notification WHERE NotificationID = NotificationID ";
                    $paginationSql = "SELECT COUNT(*) AS total FROM notification WHERE UserID = '{$_SESSION['username']}'";

                    //apply filters
                    if (isset($_GET['apply'])) {
                                        // Title filter
                                        if (!empty($_GET['title'])) {
                                            $title = $conn->real_escape_string($_GET['title']);
                                            $sql .= " AND Title = '$title'";
                                            $paginationSql .= " AND Title = '$title'";
                                        }

                                        // Date filter
                                        if (!empty($_GET['filterDate'])) {
                                            $dateFilter = $_GET['filterDate'];
                                            $now = "now()";
                                            switch ($dateFilter) {
                                            case "Day":
                                              $sql .= " AND timestampdiff(Day,Date,$now) < 1";
                                              $paginationSql .= " AND timestampdiff(Day,Date,$now) < 1";
                                              break;
                                            case "Week":
                                              $sql .= " AND timestampdiff(WEEK,Date,$now) < 1";
                                              $paginationSql .= " AND timestampdiff(WEEK,Date,$now) < 1";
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
                                              $sql .= " AND timestampdiff(YEAR,Date,$now) >= 1 ";
                                              $paginationSql .= " AND timestampdiff(YEAR,Date,$now) >= 1 "; 
                                              break;
                                          }
                                            
                                        }
                                    }
                                    // Search filter
                                    if (!empty($_GET['search'])) {
                                        $search = $conn->real_escape_string($_GET['search']);
                                        $sql .= " AND (Title LIKE '%$search%' OR Sender LIKE '%$search%' OR Date LIKE '%$search%' OR Message LIKE '%$search%')";
                                        $paginationSql .= " AND (Title LIKE '%$search%' OR Sender LIKE '%$search%' OR Date LIKE '%$search%' OR Message LIKE '%$search%')";
                                    }

                                    // Reset button → show all
                                    if (isset($_GET['reset'])) {
                                        $sql = "SELECT * FROM notification WHERE UserID = '{$_SESSION['username']}'";
                                        $paginationSql = "SELECT COUNT(*) AS total FROM notification WHERE UserID = '{$_SESSION['username']}'";
                                    }


                    $limit = 5; // number of records per page
                    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                    if ($page < 1) $page = 1;

                    $offset = ($page - 1) * $limit;

                    // --- Count total records ---
                    
                    $resultCount = $conn->query($paginationSql);
                    $rowCount = $resultCount->fetch_assoc();
                    $totalRecords = $rowCount['total'];
                    $totalPages = ceil($totalRecords / $limit);





                    $sql .= " ORDER BY Date DESC LIMIT $offset, $limit";
                    
                    $applications = $conn->query($sql);
                    if ($applications->num_rows == 0) echo "<tr><td colspan=\"4\">No adoption records found</td><tr>";
                    while ($record = $applications->fetch_assoc()) {
                        echo "<tr>
                                <td>{$record['Title']}</td>
                                <td>".Date('Y-m-d', strtotime($record['Date']))."</td>
                                <td>{$record['Message']}</td>
                                <td>{$record['Sender']}</td>
                              </tr>";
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