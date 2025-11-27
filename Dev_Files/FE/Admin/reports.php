<?php
session_start();
if (!(isset($_SESSION['username']) && $_SESSION['role'] == 'Admin')) {
    header("Location: ../loginForm.php");
    exit();
}

require '../../BE/connection.php';

// Collecting data
$result = null;
$chartData = [];
$error = "";

if (isset($_POST['runQuery'])) {
    $customQuery = trim($_POST['customQuery']);

    // Donations per Month
    /*SELECT DATE_FORMAT(Date, '%Y-%m') AS label, SUM(Amount) AS value
        FROM donation
        GROUP BY DATE_FORMAT(Date, '%Y-%m')
        ORDER BY label;
    */ 
    // Top Donors
    /* SELECT `UserID(Donor)` AS label, SUM(Amount) AS value
       FROM donation
        WHERE Anonymous = 0
        GROUP BY `UserID(Donor)`
        ORDER BY value DESC
        LIMIT 10;
    */
    // Donations by Acknowledgment Status
    /*
        SELECT Acknowledged AS label, COUNT(*) AS value
        FROM donation
        GROUP BY Acknowledged;
    
    */
    // Anonymous vs Named Donations
    /*  SELECT 
        CASE WHEN Anonymous = 1 THEN 'Anonymous' ELSE 'Named' END AS label,
        COUNT(*) AS value
        FROM donation
        GROUP BY label;
    */

    if (stripos($customQuery, "select") === 0) {
        $result = $conn->query($customQuery);

        if ($result && $result->num_rows > 0) {
            // Add headers
            $fields = $result->fetch_fields();
            $header = [];
            foreach ($fields as $f) {
                $header[] = $f->name;
            }
            $chartData[] = $header;

            while ($row = $result->fetch_assoc()) {
                $chartData[] = array_values($row);
            }
        } elseif ($result === false) {
            $error = "Query failed: " . $conn->error;
        } else {
            $error = "Query returned no results.";
        }
    } else {
        $error = "Only SELECT queries are allowed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>R4P | Admin Dashboard</title>
    <link rel="stylesheet" href ="../../CSS/reports.css">
      <link rel="icon" href="../../Images/White Logo.PNG" type="image/x-icon">
    <script src="https://www.gstatic.com/charts/loader.js"></script>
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
                <a href="../Admin/userManagement.php" class="nav-link">
                    <div class="nav-icon">
                        <img src="../../Images/dash-users-solid-full.svg" class ="dash-icon-img">
                    </div>
                    <span class="nav-text">User Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../Admin/reports.php" class="nav-link active">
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
                <span class="header">Reports & Analytics</span>
            </div>
            
            <div class="user-menu">
                <div class="user-info">
                    <div class="user-avatar"><?php echo "<p>" . strtoupper($_SESSION['name'])[0] . strtoupper($_SESSION['surname'])[0] . "</p>"; ?></div>
                    <div class="user-details">
                        <div class="user-name"><?= "<p> {$_SESSION['name']} {$_SESSION['surname']} </p>" ?> <?php echo "<p> {$_SESSION['username']} </p>"; ?></div>
                        <div class="user-role"><?php echo "<p> {$_SESSION['role']} </p>"; ?></div>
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
                <h2>Reports Overview</h2>
            </div>

            <section class="query-section">
                <h2>Custom Query</h2>
                <?php
                    if (!empty($error)) {
                        echo "<p style='color:red;'>$error</p>";
                    }
                ?>

                <form method="POST">
                    <textarea name="customQuery" rows="5" placeholder="Write your SELECT SQL query here..." required>
                        <?php
                            if (isset($_POST['customQuery'])) {
                                echo htmlspecialchars($_POST['customQuery']);
                            }
                        ?>
                    </textarea>
                    <br><br>
                    <button type="submit" name="runQuery">Run</button>
                </form>
             </section>

            
            <section class="common-queries">
                <h2>Common Queries</h2>

                <!-- Donations -->
                <button onclick="document.querySelector('textarea[name=customQuery]').value=`SELECT DATE_FORMAT(Date, '%Y-%m') AS Month, SUM(Amount) AS Total_Donations FROM donation GROUP BY DATE_FORMAT(Date, '%Y-%m') ORDER BY Month;`;">
                    Donations per Month
                </button>

                <button onclick="document.querySelector('textarea[name=customQuery]').value=`SELECT u.Name AS Donor, SUM(d.Amount) AS Total_Donated FROM donation d JOIN user u ON d.\`UserID(Donor)\` = u.UserID WHERE d.Anonymous = 0 GROUP BY u.UserID ORDER BY Total_Donated DESC LIMIT 5;`;">
                    Top Donors
                </button>

                <button onclick="document.querySelector('textarea[name=customQuery]').value=`SELECT Acknowledged AS Status, COUNT(*) AS Donation_Count FROM donation GROUP BY Acknowledged;`;">
                    Acknowledged vs Not
                </button>

                <!-- Animals -->
                <button onclick="document.querySelector('textarea[name=customQuery]').value=`SELECT Species AS Animal_Type, COUNT(*) AS Total_Animals FROM animal GROUP BY Species;`;">
                    Animals by Species
                </button>

                <button onclick="document.querySelector('textarea[name=customQuery]').value=`SELECT CASE WHEN Adopted = 1 THEN 'Adopted' ELSE 'Not Adopted' END AS Adoption_Status, COUNT(*) AS Animal_Count FROM animal GROUP BY Adopted;`;">
                    Adoption Status
                </button>

                <button onclick="document.querySelector('textarea[name=customQuery]').value=`SELECT DATE_FORMAT(Date, '%Y-%m') AS Month, COUNT(*) AS Admissions FROM treatment GROUP BY Month ORDER BY Month;`;">
                    Animals Admitted per Month
                </button>

                <!-- Users -->
                <button onclick="document.querySelector('textarea[name=customQuery]').value=`SELECT Role AS User_Role, COUNT(*) AS User_Count FROM user GROUP BY Role;`;">
                    Users by Role
                </button>

                <!-- Cruelty Reports -->
                <button onclick="document.querySelector('textarea[name=customQuery]').value=`SELECT Severity AS Report_Severity, COUNT(*) AS Report_Count FROM crueltyreport GROUP BY Severity;`;">
                    Reports by Severity
                </button>

                <button onclick="document.querySelector('textarea[name=customQuery]').value=`SELECT Status AS Report_Status, COUNT(*) AS Report_Count FROM crueltyreport GROUP BY Status;`;">
                    Resolved vs Unresolved Reports
                </button>
            </section>



            <?php
            if (!empty($chartData)) {
                echo '<section class="query-results">';
                echo '<h2>Query Results</h2>';
                echo '<table>';
                echo '<thead><tr>';
                foreach ($chartData[0] as $head) {
                    echo '<th>' . htmlspecialchars($head) . '</th>';
                }
                echo '</tr></thead><tbody>';
                for ($i = 1; $i < count($chartData); $i++) {
                    echo '<tr>';
                    foreach ($chartData[$i] as $val) {
                        echo '<td>' . htmlspecialchars($val) . '</td>';
                    }
                    echo '</tr>';
                }
                echo '</tbody></table></section>';
            }
            ?>

            <?php
            if (!empty($chartData)) {
            ?>
                <section class="chart-options">
                    <h2>Visualize Data</h2>
                    <label for="chartType">Chart Type:</label>
                    <select id="chartType">
                        <option value="PieChart">Pie Chart</option>
                        <option value="BarChart">Bar Chart</option>
                        <option value="LineChart">Line Chart</option>
                    </select>
                    <button onclick="drawChart()">Generate Chart</button>
                </section>

                <div id="chart"></div>
            <?php
            }
            ?>

        </section>
    </main>

    <script>
        google.charts.load('current', { 'packages': ['corechart'] });
        var chartData = <?php echo !empty($chartData) ? json_encode($chartData) : '[]'; ?>;

        function drawChart() {
            if (!chartData || chartData.length < 2) {
                alert("Query results must have at least two rows (header and one data row) to be charted.");
                return;
            }

            // Convert the second column to a number for charting
            for (let i = 1; i < chartData.length; i++) {
                if (!isNaN(chartData[i][1])) {
                    chartData[i][1] = parseFloat(chartData[i][1]);
                } else {
                    alert("The second column must contain numeric values for charting.");
                    return;
                }
            }

            var data = google.visualization.arrayToDataTable(chartData);
            var chartType = document.getElementById("chartType").value;
            var chart;

            var options = {
                title: chartData[0][0] + " vs " + chartData[0][1],
                titleTextStyle: { fontSize: 20 },
                height: 500,
                backgroundColor: '#f9f9f9',
                legend: { position: 'bottom' }
            };

            switch (chartType) {
                case "PieChart":
                    chart = new google.visualization.PieChart(document.getElementById("chart"));
                    break;
                case "BarChart":
                    chart = new google.visualization.BarChart(document.getElementById("chart"));
                    break;
                case "LineChart":
                    chart = new google.visualization.LineChart(document.getElementById("chart"));
                    break;
                default:
                    alert("Select Chart Type.");
                    return;
            }

            chart.draw(data, options);
        }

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