<?php
    session_start();
    if (!(isset($_SESSION['username']))) {
        header("Location: loginForm.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation form</title>
    <link rel="stylesheet" href="../CSS/fundR.css">
</head>
<body>
 <header><!--HEADER SECTION-->
            <!-- Navbar -->
            <nav class="navbar">
                <div class="nav-container">
                <div class="logo-and-name">
                    <img src="../Images/Logo No Background.png" alt="SPCA Logo" class="logo">
                    <div class="navbar-brand">Rugs for Pugs</div>
                </div>
                <ul class="navbar-nav">
                    <li><a href="../HTML/index (logged in).php">Dashboard</a></li>
                    <li><a href="About.html">About Us</a></li>
                    <li><a href="animalIntake(client).html">Services</a></li>
                    <li class="dropdown">
                    <a href="#get-involved">Get Involved</a>
                    <ul class="dropdown-menu">
                        <li><a href="CrueltyMan.html">Report</a></li>
                        <li><a href="Adoption.html">Adopt</a></li>
                        <li><a href="communityEngagement(client).html">Volunteer</a></li>
                    </ul>
                    </li>
                    <li><a href="Contact.html">Contact Us</a></li>
                    <li><a href="../PHP/logout.php">Logout</a></li>
                </ul>
                </div>
            </nav> 
        </header>
        <!--Fund raising overview-->
         <section class="hero-section">
           <!-- <h1 class="hero-title">Donations</h1> -->
        </section> 
        <br>
        <br>
    <!--Form-->
 <section class="Give">
    <article class="Giveinfo">
        <h2>Purpose and reasons for Donation</h2>
     <p>Your donation goes directly towards improving the lives of animals in our care. Every contribution helps us provide food to keep them healthy, shelter to keep them safe, and veterinary care to ensure they receive the treatment they need. Donations also allow us to maintain proper kennels and supply other essential items that make their daily lives more comfortable. Beyond the animals’ immediate needs, 
        your support helps us cover crucial operational costs such as water and electricity—services that keep our facilities running and allow us to continue our mission without interruption.
        By donating, you are not only helping us rescue and care for animals in need, but you are also ensuring that we have the resources to keep them safe, healthy, 
        and on the path to finding loving homes.</p>
    </article>
    <article class="Giveplan">
        <h2>Impact of Donations</h2>
     <p>Every contribution makes an immediate difference.
         Without the help of donors, many animals would face hunger, illness, or even death. 
         Your support allows us to act quickly in emergencies, provide critical treatments, and ensure that no animal is left without the care they deserve.</p>
    </article>
  <article class="Giveform">
    <form action="../PHP/donation.php" method="POST" id="donation-form">
        <label>Name</label><br>
        <input type="text" id="name" value="<?php echo "{$_SESSION['name']} {$_SESSION['surname']}" ?>" disabled><br>
        <textarea placeholder="What specifically are you donating to"></textarea><br>
        <label>Amount</label><br>
        <input type="number" id="amount" name="amount" placeholder="Rands" step="0.01" required><br>
        <label>Donate Anonymously</label>
        <input type="checkbox" id="anonymous" name="anonymous"><br>
        <input class="donate" type="submit" name="donate" value="Donate" id="donate-btn">
    </form>
   </article>
</section>
    <br>
    <br>
</body>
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
                <li><a href="loginForm.php?action=d">Donate</a></li>
                <li><a href="#">Report Cruelty</a></li>
                <li><a href="loginForm.php?action=a">Adopt an Animal</a></li>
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
</html>