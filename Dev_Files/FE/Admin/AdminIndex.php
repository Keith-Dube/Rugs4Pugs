<!-- Admin Dashboard -->
 <?php 
    session_start();
    if (!(isset($_SESSION['username']) && ($_SESSION['role'] == 'Admin'))) {
      header("Location: ../loginForm.php");
      exit();
    } 
    include '../../BE/connection.php';

    $sql = "SELECT Title, Message, Date FROM notification WHERE UserID='ADM250000' ORDER BY Date DESC LIMIT 10";

    $result = $conn->query($sql);
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>R4P | Admin Dashboard</title>
    <link rel="stylesheet" href ="../../CSS/dashboard.css">
    <link rel="icon" href="../../Images/White Logo.PNG" type="image/x-icon">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <img src="../../Images/Orange Logo.PNG" alt="SPCA Logo" class ="logo-img">
            </div>
            <div class="sidebar-brand">Rugs For Pugs<br>Admin</div>
        </div>
        
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a href="../Admin/AdminIndex.php" class="nav-link active">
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
                <span class="header">Administrative Dashboard</span>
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
            <div class="section-title">
                <h2>Dashboard Overview</h2>
            </div>

            <!-- Stats Cards -->
            <section class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: rgba(65, 105, 225, 0.1); color: var(--primary-color);">
                        <img src="../../Images/paw-solid-full .svg" class ="stat-icon-img">
                    </div>
                    <div class="stat-details">
                        <div class="stat-value"><?php
                                                    $query = "SELECT COUNT(AnimalID) AS animals FROM animal WHERE (Deleted = FALSE) AND (Adopted = FALSE)";
                                                    $res = $conn->query($query);
                                                    if(!$res){
                                                    }
                                                    else{
                                                        $row = $res->fetch_assoc();
                                                        echo "<p>{$row['animals']}</p>";
                                                    }
                                                ?>
                        </div>
                        <div class="stat-label">Total Animals</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: rgba(252, 163, 17, 0.1); color: var(--secondary-color);">
                        <img src="../../Images/coution-house-solid-full.svg" class ="stat-icon-img">
                    </div>
                    <div class="stat-details">
                        <div class="stat-value">
                        <?php 
                            $pendingQuery = "SELECT COUNT(AdoptionRecordID) AS pending FROM adoptionrecord WHERE Status = 'Pending'";
                            $pendingRes = $conn->query($pendingQuery);
                            if(!$pendingRes){
                            }
                            else{
                                $pendingRow = $pendingRes->fetch_assoc();
                                echo number_format($pendingRow['pending']);
                            }
                        ?></div>
                        <div class="stat-label">Pending Adoptions</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: rgba(230, 57, 70, 0.1); color: var(--critical-color);">
                        <img src="../../Images/triangle-exclamation-solid-full.svg" class ="stat-icon-img">
                    </div>
                    <div class="stat-details">
                        <div class="stat-value">
                            <?php
                                $query = "SELECT COUNT(ReportID) AS reports FROM crueltyreport";
                                $res = $conn->query($query);
                                if(!$res){
                                }
                                else{
                                    $row = $res->fetch_assoc();
                                    echo number_format($row['reports']);
                                }
                            ?>
                        </div>
                        <div class="stat-label">Cruelty Reports</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: rgba(40, 167, 69, 0.1); color: var(--success);">
                        <img src="../../Images/circle-dollar-to-slot-solid-full.svg" class ="stat-icon-img">
                    </div>
                    <div class="stat-details">
                        <div class="stat-value">
                            <?php
                                $query = "SELECT SUM(Amount) AS donations FROM donation";
                                $res = $conn->query($query);
                                if(!$res){
                                }
                                else{
                                    $row = $res->fetch_assoc();
                                    echo "R ".number_format($row['donations'],2);
                                }
                            ?>
                        </div>
                        <div class="stat-label">Donations</div>
                    </div>
                </div>
            </section>
            
            <!-- Recent Activity & Reports -->
            <section class="table-reports">
                <!-- Recent Activity Table -->
                <section class="table-container">
                    <h3>Recent Activity</h3>

                    <table class="user-table">
                        <thead>
                        <tr>
                            <th>Title</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if ($result && $result->num_rows > 0) { ?>
                            <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['Title']); ?></td>
                                <td>
                                <?php 
                                    if (!empty($row['Message'])) { 
                                    echo $row['Message']; 
                                    } else {
                                    echo '-';
                                    } 
                                ?>
                                </td>
                                <td><?php echo date("M d, Y, g:i A", strtotime($row['Date'])); ?></td>
                            </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                            <td colspan="3" style="text-align:center;">No recent activity</td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                    <a href="../notifications.php" class="btn btn-primary" style="float:right;"> View All</a>
                </section>


                <!-- Reports Section -->
                <section class="reports">
                    <div class="report-card">
                        <div class="report-header">
                            <h3>Cruelty Reporting Rates</h3>
                        </div>
                        <div class="Animalgraph">
                              <?php
                                    $crueltyCount = "SELECT 
                                                MONTHNAME(Date) AS Month,
                                                COUNT(*) AS Total
                                                FROM crueltyreport
                                                WHERE YEAR(Date) = YEAR(CURDATE())  -- current year
                                                GROUP BY MONTH(Date)
                                                ORDER BY MONTH(Date)";

                                    $crueltyRes = $conn->query($crueltyCount);

                                    $chartRows = [];

                                    if ($crueltyRes && $crueltyRes->num_rows > 0) {
                                        while ($r = $crueltyRes->fetch_assoc()) {
                                        $chartRows[] = "['{$r['Month']}', {$r['Total']}]"; 
                                        }
                                    }
                                ?>

                                <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
                                <script type="text/javascript">
                                google.charts.load('current', {'packages':['bar']});
                                google.charts.setOnLoadCallback(drawChart2);

                                function drawChart2() {
                                    var data = google.visualization.arrayToDataTable([
                                    ['Month', 'Number of Reports'],
                                    <?php echo implode(",", $chartRows); ?>
                                    ]);

                                    var options = {
                                    chart: {
                                        title: 'Cruelty Reports by Month'
                                    },
                                    bars: 'vertical',
                                    height: 500,
                                    legend: { position: 'none' }, 
                                    bar: { groupWidth: '25%' },
                                    colors: ['#4169E1'],
                                    
                                    };

                                    var chart = new google.charts.Bar(document.getElementById('crueltyChart'));
                                    chart.draw(data, google.charts.Bar.convertOptions(options));
                                }
                                </script>
                                <div id="crueltyChart" style="width: 90%; height: 90%;"></div>     
                        </div>
                    </div>
                    
                    <div class="report-card">
                        <div class="report-header">
                            <h3>Animals Intaken</h3>
                        </div>
                        <div class="Animalgraph">
                            <script type="text/javascript">
                                google.charts.load('current', {'packages':['corechart']});
                                google.charts.setOnLoadCallback(drawChart);

                                function drawChart() {
                                var data = google.visualization.arrayToDataTable([
                                    ['Species', 'Count'],
                                    <?php
                                    // query the database
                                    $sql = "SELECT Species, COUNT(*) as totalNum FROM animal GROUP BY Species";
                                    $result = $conn->query($sql);

                                    if ($result && $result->num_rows > 0) {
                                        // loop rows and echo directly
                                        while ($row = $result->fetch_assoc()) {
                                        echo "['" . $row['Species'] . "', " . $row['totalNum'] . "],";
                                        }
                                    }
                                    ?>
                                ]);

                                var options = {
                                 
                                    height: 500,
                                    width: '100%',
                                };

                                var chart = new google.visualization.PieChart(document.getElementById('Animalchart'));
                                chart.draw(data, options);
                                }
                            </script>
                            <div id="Animalchart" style="width: 90%; height: 90%;"></div>
                        </div>
                    </div>
                </section>
            </section>
          

        </section>
            
        <!-- Quick Actions -->
        <section class="actions-card">
            <div class="activity-header">
                <h3>Quick Actions</h3>
            </div>
            
            <div class="actions-grid">
                <a href="intake.php" class="action-btn">
                    <div class="action-icon" style="color: var(--primary-color);">
                        <img src="../../Images/plus-solid-full.svg" class ="stat-icon-img">
                    </div>
                    <span class="action-label">Add New Animal</span>
                </a>
                
                <a href="../CrueltyReportingDash.php" class="action-btn">
                    <div class="action-icon" style="color: var(--critical-color);">
                        <img src="../../Images/table-list-solid-full.svg" class ="stat-icon-img">
                    </div>
                    <span class="action-label">Cruelty Reports</span>
                </a>
                
                <a href="viewDonations.php" class="action-btn">
                    <div class="action-icon" style="color: var(--success);">
                        <img src="../../Images/circle-dollar-to-slot-solid-full.svg" class ="stat-icon-img">
                    </div>
                    <span class="action-label">View Donations</span>
                </a>
                
                <a href="registerStaff.php" class="action-btn">
                    <div class="action-icon" style="color: var(--secondary-color);">
                        <img src="../../Images/user-plus-solid-full.svg" class ="stat-icon-img">
                    </div>
                    <span class="action-label">Add Staff Member</span>
                </a>
            </div>
        </section>
    </main>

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
</body>
</html>