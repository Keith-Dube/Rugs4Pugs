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

    var options = {
      title: 'Animal Intake'
    };

    var chart = new google.visualization.PieChart(document.getElementById('piechart'));
    chart.draw(data, options);
  }
</script>
