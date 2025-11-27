<?php
    session_start();
    if (!(isset($_SESSION['username']) && $_SESSION['role'] == 'Client')) {
        header("Location: ../index.php");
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

    $sql = "SELECT * FROM donation WHERE `UserID(Donor)` = '{$_SESSION['username']}'";
    $result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rugs4Pugs - Donate</title>
    <link rel="stylesheet" href="../../CSS/Donations.css">
    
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
                <li><a href="../Client/Adoptions.php">Adopt</a></li>
                <li><a href="../Client/Applications.php">My Applications</a></li>
                <li><a href="../Client/Donations.php" class="active">Donations</a></li>
                <li><a href="../Client/Profile.php">Profile</a></li>
                <li><a href="../../BE/logout.php" class="logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Title -->
        <div class="section-title">
            <h2>Support Our Mission</h2>
            <p>Your donation helps us rescue, care for, and rehome animals in need</p>
        </div>

        <!-- Donation Form and Impact -->
        <div class="donation-container">
            <!-- Donation Form -->
            <div class="donation-form">
                <h3>Make a Donation</h3>
                <p class="form-group">Your support makes a difference in the lives of animals</p>
                
                <form id="donationForm" action="..\..\BE\donation.php" method="POST">
                    <div class="form-group">
                        <label for="amount">Donation Amount (ZAR)</label>
                        <div class="custom-amount">
                            <span>R</span>
                            <input type="number" name="amount" id="customAmount" placeholder="Other amount" min="10">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="donationType">Donation Type</label>
                        <select id="donationType">
                            <option value="one-time">One-time Donation</option>
                            <option value="monthly">Monthly Donation</option>
                            <option value="quarterly">Quarterly Donation</option>
                            <option value="yearly">Yearly Donation</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Payment Method is only with a valid debit/credit card.</label>
                        <div class="payment-methods">
                            <label class="payment-method">
                                <div class="credit-card-icon">
                                     <img src="../../Images/credit-card-solid-full.svg" alt="../../Images/adoptLogo.png" class="credit-card-icon-img">
                                </div>
                                Card
                            </label>
                        </div>
                    </div>

                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName">Name on Card</label>
                            <input type="text" name="firstname" id="firstName" required>
                        </div>
                        <div class="form-group">
                            <label for="lastName">Surname on Card</label>
                            <input type="text" name="lastname" id="lastName" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Card Number</label>
                        <input type="number" name="email"id="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message (Optional)</label>
                        <textarea id="message" name="message" rows="3" placeholder="Add a personal message with your donation"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="anonymous" required>
                            I WISH TO REMAIN ANONYMOUS
                        </label>
                    </div>
                    
                    <button type="submit" name="submit" class="btn btn-primary">Donate Now</button>
                </form>
            </div>
            
            <!-- Donation Impact -->
            <div class="donation-impact">
                <h3 class="impact-title">Your Impact</h3>
                
                <div class="impact-item">
                    <div class="impact-icon">
                        <img src="../../Images/utensils-solid-full.svg" class ="impact-icon-img">
                    </div>
                    <div class="impact-text">
                        <h4>Feed Animals</h4>
                        <p>R100 feeds a shelter animal for one week</p>
                    </div>
                </div>
                
                <div class="impact-item">
                    <div class="impact-icon">
                        <img src="../../Images/syringe-solid-full.svg" class ="impact-icon-img">
                    </div>
                    <div class="impact-text">
                        <h4>Provide Vaccinations</h4>
                        <p>R250 vaccinates one animal against common diseases</p>
                    </div>
                </div>
                
                <div class="impact-item">
                    <div class="impact-icon">
                        <img src="../../Images/stethoscope-solid-full.svg" class ="impact-icon-img">
                    </div>
                    <div class="impact-text">
                        <h4>Medical Care</h4>
                        <p>R500 provides emergency medical care for an injured animal</p>
                    </div>
                </div>
                
                <div class="impact-item">
                    <div class="impact-icon">
                        <img src="../../Images/house-solid-full.svg" class ="impact-icon-img">
                    </div>
                    <div class="impact-text">
                        <h4>Shelter Operations</h4>
                        <p>R1000 helps maintain our shelter facilities for a day</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Donation History -->
        <section class="donation-history">
            <div class="history-header">
                <h3>Your Donation History</h3>
                <div class="history-filters">
                    <select>
                        <option>All Donations</option>
                        <option>This Month</option>
                        <option>Last 3 Months</option>
                        <option>This Year</option>
                    </select>
                </div>
            </div>
            
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if ($result->num_rows == 0) {
                            echo "<div class=\"no-donations\">
                                    <div class=\"no-donations-icon\">
                                        <img src=\"../../Images/hand-holding-dollar-solid-full.svg\" class =\"no-donations-icon-img\">
                                    </div>
                                    <h3>No donation history yet</h3>
                                    <p>Your donations will appear here once you've made your first contribution</p>
                                  </div>";
                        }
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>".Date('M d, Y', strtotime($row['Date']))."</td>
                                    <td>".number_format($row['Amount'], 2)."</td>
                                  </tr>";
                        }
                    ?>
        
                </tbody>
            </table>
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
                <li><a href="../index.php/#services">Services</a></li>
                <li><a href="../Animals.php">Adoptable Pets</a></li>
                <li><a href="../CrueltyReportingClient.html">Report Cruelty</a></li>
                <li><a href="../communityEngagement(client).php">Volunteer</a></li>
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