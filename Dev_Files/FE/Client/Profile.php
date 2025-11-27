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

    $sql = "SELECT u.*,
            SUM(d.Amount) AS Total,
            SUM(i.`Duration(hours)`) AS Hours,
            COUNT(DISTINCT a.AdoptionRecordID) AS Applications,
            SUM(CASE WHEN a.Status = 'Pending' THEN 1 ELSE 0 END) AS Active
            FROM user u
            LEFT JOIN donation d ON u.UserID = d.`UserID(Donor)`
            LEFT JOIN interaction i ON u.UserID = i.`UserID(Volunteer)`
            LEFT JOIN adoptionrecord a ON u.UserID = a.`UserID(Client)`
            WHERE u.UserID = '{$_SESSION['username']}'
            GROUP BY u.UserID";
    $result = $conn->query($sql);
    $profile = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rugs4Pugs - My Profile</title>
    <link rel="stylesheet" href="../../CSS/Profile.css">
    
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
                <li><a href="../Client/Donations.php" >Donations</a></li>
                <li><a href="../Client/Profile.php" class="active">Profile</a></li>
                <li><a href="../../BE/logout.php" class="logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Title -->
        <div class="section-title">
            <h2>My Profile</h2>
            <p>Manage your account settings </p>
        </div>

        <!-- Profile Layout -->
        <div class="profile-container">
            <!-- Profile Sidebar -->
            <div class="profile-sidebar">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <img src="../../Images/user-regular-full.svg" alt="user-img" class="user-img-icon">
                    </div>
                    <h3><?= "{$profile['Name']} {$profile['Surname']}"; ?></h3>
                    <!-- <p>Member since February 2025</p> -->
                </div>

                <div class="profile-stats">
                    <div class="stat-item">
                        <span class="stat-label">Adoption Applications</span>
                        <span class="stat-value"><?=number_format($profile['Applications']?? 0);?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Active Applications</span>
                        <span class="stat-value"><?=number_format($profile['Active'] ?? 0);?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Total Donations</span>
                        <span class="stat-value">R <?=number_format($profile['Total'] ?? 0, 2);?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Volunteer Hours</span>
                        <span class="stat-value"><?=number_format($profile['Hours'] ?? 0);?></span>
                    </div>
                </div>

                <a href="../../BE/logout.php"><button class="btn btn-outline" style="width: 100%;">Logout</button></a>
            </div>

            <!-- Profile Content -->
            <div class="profile-content">
                <div class="profile-tabs">
                    <button class="tab-button active" data-tab="personal">Personal Info</button>
                    <button class="tab-button" data-tab="password">Password</button>
                </div>

                <!-- Personal Info Tab -->
                <div class="tab-content active" id="personal-tab">
                    <form id="personalInfoForm" action="../../BE/ChangeDetails.php?id=<?=$_SESSION['username'];?>" method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name</label>
                                <input type="text" name="firstname" id="firstName" value="<?=$profile['Name'];?>" required>
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last Name</label>
                                <input type="text" name="lastname" id="lastName" value="<?=$profile['Surname'];?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" name="email" id="email" value="<?=$profile['email'];?>" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" name="phone" pattern="^0[0-9]{9}$" maxLength="10" id="phone" value="<?=$profile['PhoneNumber'];?>" required>
                        </div>

                        <!-- <div class="form-group">
                            <label for="address">Address</label>
                            <textarea id="address" rows="3">123 Main Street, Makhanda, 6139</textarea>
                        </div> -->

                        <!-- <div class="form-row">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" value="Makhanda">
                            </div>
                            <div class="form-group">
                                <label for="postalCode">Postal Code</label>
                                <input type="text" id="postalCode" value="6139">
                            </div>
                        </div> -->

                        <button type="submit" name="changeDetails" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>

                <!-- Password Tab -->
                <div class="tab-content" id="password-tab">
                    <form id="passwordForm" action="../../BE/ChangeDetails.php?id=<?=$_SESSION['username'];?>" method="POST">
                        <div class="form-group">
                            <label for="currentPassword">Current Password</label>
                            <input type="password" name="currentpassword" id="currentPassword" value="********" required>
                        </div>

                        <div class="form-group">
                            <label for="newPassword">New Password</label>
                            <input type="password" name="newpassword" id="newPassword" required>
                            <p class="form-note">Must be at least 8 characters with a mix of letters, numbers, and symbols.</p>
                        </div>

                        <div class="form-group">
                            <label for="confirmPassword">Confirm New Password</label>
                            <input type="password" name="confirmpassword" id="confirmPassword" required>
                        </div>

                        <button type="submit" name="changePassword" class="btn btn-primary">Update Password</button>
                    </form>
                </div>


                <!-- Danger Zone -->
                <div class="danger-zone">
                    <h3><i class="fas fa-exclamation-triangle"></i> Danger Zone</h3>
                    <p>Once you delete your account, there is no going back. Please be certain.</p>
                    
                    <div style="display: flex; gap: 1rem;">
                        <!-- <button type="button" class="btn btn-danger-outline">Deactivate Account</button> -->
                        <a href="../../BE/deleteAccount.php?id=<?= $_SESSION['username']; ?>"><button class="btn btn-danger" id="deleteAccount" onclick="return confirm('Are you sure you want to delete your account?');">Delete Account</button></a>
                    </div>
                </div>
            </div>
        </div>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab functionality
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    
                    // Remove active class from all buttons and contents
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));
                    
                    // Add active class to clicked button and corresponding content
                    this.classList.add('active');
                    document.getElementById(`${tabId}-tab`).classList.add('active');
                });
            });
            
        });
    </script>

</body>
</html>