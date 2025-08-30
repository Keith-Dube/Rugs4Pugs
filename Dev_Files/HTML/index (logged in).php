<?php 
  session_start();
  if (!(isset($_SESSION['username']))) {
    header("Location: ../HTML/loginForm.php");
    exit();
  }
  include '../PHP/connection.php';
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Home | Rugs for Pugs</title>
  <link rel="stylesheet" href="../CSS/index(logged in).css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <div class="nav-container">
      <div class="logo-and-name">
        <img src="../Images/White Logo.PNG" alt="SPCA Logo" class="logo">
        <div class="navbar-brand">Rugs for Pugs</div>
      </div>
      <ul class="navbar-nav">
        <li><a href="index.html">Home</a></li>
        <li><a href="#adoption-content">Adoption History</a></li>
        <li><a href="#adoption-content">Donation History</a></li>
        <li class="dropdown">
          <a href="../PHP/notifications.php">Notifications</a>
          <ul class="dropdown-menu">
            <?php 
              $id = $_SESSION['username'];
              $query = "SELECT * FROM notification WHERE UserID = '$id' ORDER BY Date DESC"; //might want to order by date descending
              $res = $conn->query($query);
              while($row = $res->fetch_assoc()){
                  echo "<li><a href = \"notification.php?not_id={$row['NotificationID']}\"><p>{$row['Title']}</p><p>{$row['Date']}</p></a></li>";
              }
            ?>
            <!--<li><a href="#">...</a></li>-->
          </ul>
        </li>
        <li class="dropdown"> 
          <a href="#">Utilities</a>
          <ul class="dropdown-menu">
            <li><a href="UserDetails.php">Edit my details</a></li>
            <li><a href="../PHP/logout.php">Log Out</a></li>
          </ul>
        </li>
        
      </ul>
    </div>
  </nav> 

  <main>
    
  <!-- Hero Section -->
  <section id="hero" class="hero-section">
    <div class="hero-content">
      <h1 class="hero-title">Welcome, <?php echo $_SESSION['name'] ?></h1>
      <div class="hero-buttons">
        <a href="AnimalManagement.php" class="hero-btn adopt">Adopt Now</a>
        <a href="#" class="hero-btn report">Report Cruelty</a>
        <a href="FundRaising.php" class="hero-btn donate">Donate</a>
      </div>
      <div class="user-id">
      <?php echo "<p>Your ID: {$_SESSION['username']}</p>" ; ?></p>
      </div>
    </div>
  </section>

  <section class="adoption-history">
    <div id="adoption-content">
      <h2>Your Adoption History</h2>

      <?php
       $sql = "SELECT * from animal join adoptionrecord on adoptionrecord.AnimalID = animal.AnimalID where `UserID(Client)` = '{$_SESSION['username']}'";
       $result = $conn->query($sql);

       if ($result == FALSE){
        echo "<p>Oops! We're having trouble receiving this information at the moment :/</p>" . $conn->error;
       } else{
          if ($result->num_rows == 0){
            echo "<p>You haven't adopted any animals yet! It's quite lonely here, how about <a href='#'>adopting now</a>?</p>";
          } else {
              echo "<table class='client-table'>";
              echo "<tr><th>Animal ID</th> <th>Name</th> <th>Animal Type</th> <th>Breed</th> <th>Sex</th> <th>Age</th> <th>Weight(KGs)</th> <th>Height(CMs)</th></tr>";

              while ($row = $result->fetch_assoc()){
                echo "<tr><td>{$row['AnimalID']}</td> <td>{$row['Name']}</td> <td>{$row['Species']}</td> <td>{$row['Breed']}</td> <td>{$row['Sex']}</td> <td>{$row['Age']}</td> <td>{$row['Weight']}</td> <td>{$row['Height']}</td></tr>";
              }
              echo "</table>";
            }
       }

      ?>
    </div>
  </section>

  <section class="donation-history">
    <div id="donation-content">
      <h2>Your Donation History</h2>
      <?php
       $sql = "SELECT * from donation where `UserID(Donor)` = '{$_SESSION['username']}'";
       $result = $conn->query($sql);

       if ($result->num_rows == 0){
        echo "<p>You haven't donated any money yet. Now is a good time to start! <a href='../PHP/FundRaising.php'>Make a donation</a>?</p>";
       } else {
        echo "<table class='client-table'>";
        echo "<tr><th>Donation ID</th> <th>Amount</th> <th>Date of Donation</th></tr>";

        while ($row = $result->fetch_assoc()){
          echo "<tr>
                <td>{$row['DonationID']}</td>
                <td>R " . number_format($row['Amount'], 2) . "</td>
                <td>{$row['Date']}</td>
                </tr>";
        }
        echo "</table>";
       }
      ?>

    </div>
  </section>
  </main>
   <!--FOOTER-->
       <footer class="footer">
        <div class="footer-container">
        <!-- Logo and Tagline -->
        <div class="footer-branding">
            <img src="../Images/logo.jpg" alt="SPCA Logo" class="footer-logo" />
            <p class="tagline">Protecting Animals. Inspiring Compassion.</p>
        </div>

        <!-- Navigation Links -->
        <div class="footer-nav">
            <h4>Quick Links</h4>
            <ul>
            <li><a href="#hero">Home</a></li>
            <li><a href="#about">About Us</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#contact">Contact</a></li>
            </ul>
        </div>

        <div class="footer-involved">
            <h4>Get Involved</h4>
            <ul>
                <li><a href="FundRaising.php">Donate</a></li>
                <li><a href="#">Report Cruelty</a></li>
                <li><a href="#">Adopt an Animal</a></li>
                <li><a href="#">Apply to Volunteer</a></li>            
            </ul>

        </div>

        <!-- Contact Info -->
        <div class="footer-contact">
            <h4>Contact</h4>
            <ul>
            <li>📍 123 SPCA Lane, Makhanda</li>
            <li>📞 +27 (0)46 123 4567</li>
            <li>✉️ info@makhandaspca.org.za</li>
            </ul>
        </div>

        <!-- Social Media -->
        <div class="footer-social">
            <h4>Follow Us</h4>
            <div class="social-icons">
            <a href="#"><img src="../Icons/facebook.svg" alt="Facebook" /></a>
            <a href="#"><img src="../Icons/instagram.svg" alt="Instagram" /></a>
            <a href="#"><img src="../Icons/x.svg" alt="X (Twitter)" /></a>
            </div>
        </div>
        </div>

        <div class="footer-bottom">
        <p>&copy; 2025 Makhanda SPCA. All rights reserved.</p>
        </div>
    </footer>



</body>
</html>
