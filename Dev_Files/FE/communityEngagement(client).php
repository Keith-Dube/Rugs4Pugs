<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Engagement | Rugs For Pugs</title>
    <link rel="stylesheet" href="../CSS/communityEngagement(client).css">
    <link rel="icon" href="../Images/White Logo.PNG" type="image/x-icon">
    </head>

    <body>
        <nav class="navbar">
        <div class="nav-container">
            <div class="logo-and-name">
                <div class="logo">
                    <img  src="../Images/Orange Logo.PNG" alt="SPCA Logo" class="logo-img">
                </div>
                <div class="navbar-brand">Rugs4Pugs</div>
            </div>
            
            <ul class="navbar-nav">
                <li><a href="#hero">Home</a></li>
                <li><a href="About.html">About Us</a></li>
                <li><a href="#services">Services</a></li>
                <li class="dropdown">
                    <a href="#">Get Involved</a>
                    <ul class="dropdown-menu">
                        <li><a href="CrueltyReportingClient.html">Report Cruelty</a></li>
                        <li><a href="Animals.php">Adopt an Animal</a></li>
                        <li><a href="loginForm.php?action=d">Donate</a></li>
                        <li><a href="communityEngagement(client).php#volunteer-application">Volunteer</a></li>
                    </ul>
                </li>
                <li><a href="contact.html">Contact Us</a></li>
            </ul>
            
            <div class="auth-buttons">
                <a href="../FE/loginForm.php" style="text-decoration: none;"   class="btn btn-outline">Login / Register</a>
            </div>
        </div>
    </nav>

        <section class="hero-section">
            <h2 class="hero-title">Community Engagement</h2>
        </section>

         

        <!--Events section-->
        <section class="events">
                <h2>How We Engage with Makhanda</h2>
                <p>Our clinic is committed to more than just treating animals—we actively engage with the community to promote responsible pet care and prevent cruelty. Through workshops, outreach programs, and awareness campaigns, we educate citizens about proper animal care, the importance of spaying and neutering, and the joys of adopting pets in need of loving homes. By fostering compassion and knowledge, we help create a city where every animal is safe, cared for, and valued.</p>
        </section>

        <!--GET IN TOUCH-->
        <section class="contact-us" id="contact-us">
            <article class="contact-img">
                <img src="../Images/volunteer1.jpg">
            </article>


            <article class="contact-text">
                <h2>Get in Touch With Us</h2>
                <p>If you have enquiries about how you can get involved with our efforts to engage with the community in Makhanda then we would love to assist and partner with you!</p><br>

                <ul class="contact-details">
                    <li><strong>Address:</strong> 123 SPCA Lane, Makhanda, Eastern Cape</li>
                    <li><strong>Phone:</strong> +27 (0)46 123 4567</li>
                    <li><strong>Email:</strong> info@makhandaspca.org.za</li>
                    <li><strong>Hours:</strong> Mon - Fri, 9:00 AM - 4:00 PM</li>
                </ul>
            </article>

            <article class="contact-img">
                <img src="../Images/cows1.jpg">
            </article>
           
        </section>

        <!--VOLUNTEER SECTION-->
        <section class="volunteer" id ="volunteer-application">
            <article class="program">
                <h2>Volunteer Program</h2>
                <p>Our volunteer program offers compassionate individuals the chance to make a real difference in the lives of animals. Volunteers assist with daily care tasks such as feeding, grooming, exercising, and socializing the animals, while also helping to maintain clean and safe living spaces. By joining our team, volunteers gain hands-on experience, learn about animal welfare, and become an essential part of our mission to provide love, care, and support to every animal that comes through our doors.</p>
            </article>

            <article class="apply">
                <h2>Apply to Volunteer</h2>
                <p>Join our volunteer team and make a meaningful impact in the lives of animals! Whether you have a few hours a week or more to give, your time and care can help feed, exercise, and nurture animals in need. Volunteering with us is a rewarding experience that allows you to learn, connect with like-minded animal lovers, and be part of a compassionate community dedicated to giving every animal a safe and loving environment. Apply today and help us make a difference!</p>
            </article>

            <article class="volunteer-form">
                <form action="../BE/submitApplication.php" method="post">
                    <ul class="v-form">
                        <li>
                            <input type="text" id="volunteer_name" name="volunteer_name" placeholder="First Name"><br>
                        </li>
                        <li>
                            <input type="text" id="volunteer_surname" name="volunteer_surname" placeholder="Surname"required><br>
                        </li>
                        <li>
                        
                        <input type="email" id="volunteer_email" name="volunteer_email" placeholder="Email"required><br>
                        </li>
                        <li>
                        
                        <input type="tel" pattern="^0[0-9]{9}$" maxlength="10" id="volunteer_phone_number" name="volunteer_phone_number"placeholder="Phone Number" required><br>
                        </li>
                        <li>
                        
                        <textarea id="volunteer_motivation" name="volunteer_motivation" rows="5" cols="30" placeholder="Motivation for volunteering" required></textarea><br>
                        </li>
                        <button class="button"type="submit">Submit Application</button>
                    </ul>
                    
                </form>
            </article>
        </section>

        <!-- Footer -->
  <footer class="footer">
    <div class="footer-container">
      <!-- Logo and Tagline -->
      <div class="footer-branding">
        <img src="../Images/White Logo.PNG" alt="SPCA Logo" class="footer-logo" />
        <p class="tagline">Protecting Animals. Inspiring Compassion.</p>
      </div>

      <!-- Navigation Links -->
      <div class="footer-nav">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="index.php#services">Services</a></li>
            <li><a href="Contact.html">Contact Us</a></li>
        </ul>
      </div>

      <div class="footer-involved">
        <h4>Get Involved</h4>
        <ul>
            <li><a href="loginForm.php?action=d">Donate</a></li>
            <li><a href="CrueltyReportingClient.html">Report Cruelty</a></li>
            <li><a href="Animals.php">Adopt an Animal</a></li>
            <li><a href="communityEngagement(client).php#volunteer-application">Apply to Volunteer</a></li>            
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
          <a href="#"><img src="../Images/facebook.png"/></a>
          <a href="#"><img src="../Images/insta.png"/></a>
          <a href="#"><img src="../Images/twitter.png"/></a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; 2025 Makhanda SPCA. All rights reserved.</p>
    </div>
  </footer>

  <script>
        // JavaScript for navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

    </script>

    </body>
</html>

<?php
    if (isset($_GET['success'])) {
        switch ($_GET['success']) {
            case 'true':
                echo "<script>alert('Application submitted successfully!');</script>";
                break;
            case 'false':
                echo "<script>alert('Application was not submitted.');</script>";
                break;
        }
    }
?>