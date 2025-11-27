<?php 
    session_start();
    if (!(isset($_SESSION['username']) && ($_SESSION['role'] == 'Admin' || $_SESSION['role'] == 'Veterinarian'))) {
      header("Location: loginForm.php");
      exit();
    } 
    include '../BE/connection.php';
    
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SPCA Medical Records</title>
  <link rel="stylesheet" href="../CSS/reportsAnalytics.css">
  <link rel="icon" href="../Images/White Logo.PNG" type="image/x-icon">
</head>
<body>

  <!-- Sidebar Navigation -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <h2>Rug4Pugs</h2>
      <img src="../Images/White logo.PNG" alt="Logo">
    </div>
    <nav>
      <ul>
       <li><a href="../FE/AdminAdminIndex.php" class="active"> Dashboard</a></li>
        <li><a href="../FE/aDMIN/AnimalManagement.php"> Animal Management</a></li>
        <li><a href="../FE/medicalRecords.php"> Medical Records</a></li>
        <li><a href="../FE/inventory.php">Inventory</a></li>
        <li><a href="../FE/Admin/kennelManagement.php">Kennel Management</a></li>
        <li><a href="../FE/CrueltyReportingDash.php"> Cruelty Reports</a></li>
        <li><a href="../FE/Admin/viewDonations.php"> Donations & Sponsors</a></li>
        <li><a href="../FE/Admin/userManagement.php"> User/Role Management</a></li>
        <li><a href="../FE/reportsAnalytics.php"> Reports & Analytics</a></li>
        <li><a href='../FE/notifications.php'> Notifications</a></li>
      </ul>
    </nav>
    <div class="current-user">
        <div><img src="../Images/pochita.jpg" alt="../Images/jake.jpg"></div>
        <div><?= "<p> {$_SESSION['name']} {$_SESSION['surname']} </p>" ?>
            <?php echo "<p> {$_SESSION['username']} </p>"; ?>
            <a href = '../BE/logout.php'><input type='button' class="add-animal-btn" name = "logout" value='logout'></a>
        </div>
    </div>
  </aside>

    <!-- Main Content -->
    <main class="main">
        <section class="admin-header">
            <div>
                <header class="header">
                    <h1>Reports and Analytics</h1>
                </header>
            </div>
        </section>
        
        <!--ANIMAL INTAKE REPORTS-->
        <section class="animal-reports">
            <div class="table-container">
              <h2>Animal Intake Reports</h2>
              <table class="animal-table">
                <tr>
                  <th>Animal Type</th>
                  <th>Number</th>
                </tr>
                <?php 
                    $totalCount = "SELECT COUNT(*) AS totalNum, COUNT(AnimalID) as Total, Species FROM animal GROUP BY Species";
                    $totalRes = $conn->query($totalCount);

                    if ($totalRes == FALSE){
                      echo "<p>There was an error fetching this report. </p>" .$conn->error;
                    } else {
                      if ($totalRes->num_rows == 0){
                        echo "<tr><td colspan='2'>No reports found.</td></tr>";
                      } else {
                        while ($row = $totalRes->fetch_assoc()){
                          echo "<tr>";
                          echo "<td>"  . strtolower($row['Species']). "</td>";
                          echo "<td> {$row['totalNum']} </td>";
                          echo "</tr>";
                        }
                      }
                    }
                ?>
                </table>
              </div>

                <div class="Animalgraph">
                  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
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

                    

                      var chart = new google.visualization.PieChart(document.getElementById('Animalchart'));
                      chart.draw(data, options);
                    }
                  </script>
                  <div id="Animalchart" style="width: 900px; height: 500px;"></div>
                </div>
        </section>
        

        <!--MEDICAL REPORTS-->
       <?php
          // Fetch data once and store in array
          $medicalCount = "
            SELECT 
              Species,
              SUM(CASE WHEN Vaccinated = 'Yes' THEN 1 ELSE 0 END) AS Vaccinated,
              SUM(CASE WHEN Vaccinated = 'No' THEN 1 ELSE 0 END) AS notVaccinated,
              SUM(CASE WHEN Sterilised = 'Yes' THEN 1 ELSE 0 END) AS Sterilised,
              SUM(CASE WHEN Sterilised = 'No' THEN 1 ELSE 0 END) AS notSterilised
            FROM animal
            GROUP BY Species
          ";

          $medicalRes = $conn->query($medicalCount);

          $medicalData = [];
          if ($medicalRes && $medicalRes->num_rows > 0) {
              while ($row = $medicalRes->fetch_assoc()) {
                  $medicalData[] = $row;
              }
          }
      ?>


      <section class="animal-reports">
          <div class="table-container">
            <h2>Medical Reports: Vaccinations</h2>
            <table class="animal-table">
              <tr>
                <th>Animal Type</th>
                <th>Vaccinated</th>
                <th>Not Vaccinated</th>
              </tr>
              <?php 
              $vaccRows = [];
              foreach ($medicalData as $row) {
                  echo "<tr>
                          <td>".htmlspecialchars(strtolower($row['Species']))."</td>
                          <td>{$row['Vaccinated']}</td>
                          <td>{$row['notVaccinated']}</td>
                        </tr>";
                  $vaccRows[] = "['".strtolower($row['Species'])."', {$row['Vaccinated']}, {$row['notVaccinated']}]";
              }
              ?>
            </table>
          </div>

          <div class="Animalgraph">
            <div id="vaccinationChart" style="width: 800px; height: 500px;"></div>
            <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
            <script type="text/javascript">
              google.charts.load('current', {'packages':['bar']});
              google.charts.setOnLoadCallback(drawChart);

              function drawChart() {
                var data = google.visualization.arrayToDataTable([
                  ['Animal Type', 'Vaccinated', 'Not Vaccinated'],
                  <?php echo implode(",", $vaccRows); ?>
                ]);

                var options = {
                  chart: { title: 'Medical Reports by Vaccination' },
                  bars: 'vertical',
                  height: 500,
                  legend: { position: 'top', maxLines: 2 },
                  bar: { groupWidth: '40%' },
                  colors: ['#4169E1', '#FCA311'],
                  vAxis: { format: '0', viewWindow: { min: 0 } }
                };

                var chart = new google.charts.Bar(document.getElementById('vaccinationChart'));
                chart.draw(data, google.charts.Bar.convertOptions(options));
              }
            </script>
          </div>
      </section>


        <section class="animal-reports">
          <div class="table-container">
            <h2>Medical Reports: Sterilisations</h2>
            <table class="animal-table">
              <tr>
                <th>Animal Type</th>
                <th>Sterilised</th>
                <th>Not Sterilised</th>
              </tr>
              <?php 
              $sterRows = [];
              foreach ($medicalData as $row) {
                  echo "<tr>
                          <td>".htmlspecialchars(strtolower($row['Species']))."</td>
                          <td>{$row['Sterilised']}</td>
                          <td>{$row['notSterilised']}</td>
                        </tr>";
                  $sterRows[] = "['".strtolower($row['Species'])."', {$row['Sterilised']}, {$row['notSterilised']}]";
              }
              ?>
            </table>
          </div>

          <div class="Animalgraph">
            <div id="sterilisationChart" style="width: 800px; height: 500px;"></div>
            <script type="text/javascript">
              google.charts.setOnLoadCallback(drawChartSter);

              function drawChartSter() {
                var data = google.visualization.arrayToDataTable([
                  ['Animal Type', 'Sterilised', 'Not Sterilised'],
                  <?php echo implode(",", $sterRows); ?>
                ]);

                var options = {
                  chart: { title: 'Medical Reports by Sterilisation' },
                  bars: 'vertical',
                  height: 500,
                  legend: { position: 'top', maxLines: 2 },
                  bar: { groupWidth: '40%' },
                  colors: ['#28A745', '#DC3545'], // green/red
                  vAxis: { format: '0', viewWindow: { min: 0 } }
                };

                var chart = new google.charts.Bar(document.getElementById('sterilisationChart'));
                chart.draw(data, google.charts.Bar.convertOptions(options));
              }
            </script>
          </div>
        </section>


        <!--Cruelty Cases-->
        <section class="animal-reports">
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
              ?>

              <div class="table-container">
                <h2>Cruelty Reports</h2>
                <table class="animal-table">
                  <tr>
                    <th>Month</th>
                    <th>Number of Reports</th>
                  </tr>
                  <?php 
                  if ($crueltyRes && $crueltyRes->num_rows > 0) {
                    while ($r = $crueltyRes->fetch_assoc()) {
                      echo "<tr>     
                        <td>{$r['Month']}</td>
                        <td>{$r['Total']}</td>                      
                      </tr>";

                      $chartRows[] = "['{$r['Month']}', {$r['Total']}]";                    }
                  } else {
                    echo "<tr><td colspan='2'>No reports found.</td></tr>";
                  }
                  ?>
                </table>
              </div>

              <div class="Animalgraph">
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
                      bar: { groupWiidth: '25%' },
                      colors: ['#4169E1'],
                      
                    };

                    var chart = new google.charts.Bar(document.getElementById('crueltyChart'));
                    chart.draw(data, google.charts.Bar.convertOptions(options));
                  }
                </script>
                <div id="crueltyChart" style="width: 800px; height: 500px;"></div>
              </div>
        </section>

        <section class="animal-reports">
          


        </section>



    </main>


</body>
</html> 

