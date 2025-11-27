<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rugs4Pugs | Home </title>
    <link rel="stylesheet" href="../CSS/Pre-Login.css">
    <link rel="icon" href="../Images/White Logo.PNG" type="image/x-icon">
</head>
<body>
    <!-- Navigation -->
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

    <!-- Hero Section -->
    <section id="hero" class="hero-section">
        <video autoplay muted loop playsinline class="hero-video">
            <source src="../Videos/Hero-background.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        
        <!-- Video placeholder in case video doesn't load -->
        <div class="video-placeholder"></div>

        <div class="hero-overlay"></div>

        <div class="hero-content">
            <h1 class="hero-title">Protect. Rescue. Rehome.</h1>
            <div class="hero-buttons">
                <a href="Animals.php" class="hero-btn adopt">Adopt Now</a>
                <a href="CrueltyReportingClient.html" class="hero-btn report">Report Cruelty</a>
                <a href="loginForm.php?action=d" class="hero-btn donate">Donate</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>About Makhanda SPCA</h2>
                <p>We are a non-profit organization dedicated to preventing cruelty to animals and promoting animal welfare in our community.</p>
            </div>
            
            <div class="about-content">
                <div class="about-text">
                    <p>Since 1955, the Makhanda SPCA has been serving our community through rescue operations, shelter services, veterinary care, and educational programs. Our team of dedicated staff and volunteers work tirelessly to ensure that every animal receives the care and compassion they deserve.</p>
                    <p>We believe that every animal deserves a second chance at life, and we are committed to creating a community where all animals are treated with respect and kindness.</p>
                    <a href="About.html" class="learn-more">Learn more about us <img src="../Images/arrow-right-solid-full.svg" class="arrow-img"></a>
                </div>
                <div class="about-image">
                    <img src="../Images/aboutus-sec-img.jpg">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section services" id="services">
        <div class="container">
            <div class="section-title">
                <h2>Our Services</h2>
                <p>We provide comprehensive animal welfare services to our community</p>
            </div>
            
            <div class="services-grid">
                <a style="text-decoration: none;" href="Client/animalIntake(client).html">
                <div class="service-card">
                    <div class="service-icon" style="background-color: var(--primary-color);">
                        <img src="../Images/intakeLogo.png" alt="../Images/adoptLogo.png" class="service-img">
                    </div>
                    <h3>Animal Intake</h3>
                    <p>We accept stray, rescued, and surrendered animals, providing them with immediate care and shelter.</p>
                </div>
                </a>
                
                <a style="text-decoration: none;"  href="Client/medicalTreatment(client).html">
                <div class="service-card">
                    <div class="service-icon" style="background-color: var(--accent);">
                        <img src="../Images/vetLogo.png" alt="../Images/adoptLogo.png" class="service-img">
                    </div>
                    <h3>Veterinary Services</h3>
                    <p>Our clinic provides vaccinations, treatments, spaying/neutering, and ongoing health monitoring.</p>
                </div>
                </a>
                
                <a style="text-decoration: none;" href="#">
                <div class="service-card">
                    <div class="service-icon" style="background-color: var(--secondary-color);">
                        <img src="../Images/adoptLogo.png" alt="../Images/adoptLogo.png" class="service-img">
                    </div>
                    <h3>Adoptions</h3>
                    <p>We help find loving forever homes for animals through our rigorous screening process, be a part of that.</p>
                </div>
                </a>
                
                <a style="text-decoration: none;"  href="CrueltyReportingClient.html">
                <div class="service-card">
                    <div class="service-icon" style="background-color: var(--critical-color);">
                        <img src="../Images/crueltyLogo.png" alt="../Images/adoptLogo.png" class="service-img">
                    </div>
                    <h3>Cruelty Reports</h3>
                    <p>We investigate reports of animal cruelty and work to prevent further abuse and neglect.</p>
                </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Pets Section -->
    <section class="pets-preview section">
          <div class="section-title">
                <h2>Animals Preview</h2>
            </div>
        
        <div class="animals-grid" id="animals-container">
                <?php 
                $sql = "SELECT * FROM animal WHERE (Adopted = FALSE) AND (Deleted = FALSE) Limit 6";
                include('../BE/connection.php');
                $res = $conn->query($sql);
        
                while ($row = $res->fetch_assoc()) {
                    echo "
                    <div class=\"animal-card\">
                        <div class=\"animal-image\">
                            <img src=\"../AnimalImages/{$row['Image']}\"  alt=\"Animal Image here\" class=\"animal-img\"/>
                        </div>
                        <div class=\"animal-details\">
                            <h3 class=\"animal-name\">{$row['Name']}</h3>
                            <p class=\"animal-breed\">{$row['Breed']}</p>
                            <div class=\"animal-info\">
                                <span>{$row['Species']}</span>
                                <span>{$row['Age']} years</span>
                                <span>";
                                    if ($row['Vaccinated'] == 'TRUE') {
                                        echo "Vaccinated";
                                    } else {
                                        echo "Not Vaccinated";
                                    }
                                echo "</span>
                                <span>";
                                    if ($row['Sterilised'] == 'TRUE') {
                                        echo "Sterilized";
                                    } else {
                                        echo "Not Sterilized";
                                    }
                                echo "</span>
                            </div>
                            <p class=\"animal-description\">{$row['Description']}</p>
                            <div class=\"animal-actions\">
                                <a href=\"../../BE/apply.php?AnimalID={$row['AnimalID']}\">
                                    <a href=\"../FE/loginForm.php\" class=\"btn btn-primary apply-adopt\">
                                        Adopt
                                    </a>
                                </a>
                            </div>
                        </div>
                    </div>";
                }
            ?>
        </div>

        <div class="view-all">
            <a href="Animals.php"><button class="btn btn-primary">View All Pets</button></a>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section cta">
        <div class="container">
            <div class="cta-content">
                <h2>Join us in making a difference</h2>
                <p>Your support helps us rescue, care for, and rehome animals in need. There are many ways you can get involved and make a positive impact.</p>
                <div class="cta-buttons">
                    <a href="Animals.php" class="hero-btn adopt">Adopt a Pet</a>
                    <a href="communityEngagement(client).php" class="hero-btn report">Volunteer</a>
                    <a href="loginForm.php?action=d" class="hero-btn donate">Donate</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section testimonials">
        <div class="container">
            <div class="section-title">
                <h2>What People Say</h2>
                <p>Hear from those who have adopted from us or volunteered with our organization</p>
            </div>
            
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <p class="testimonial-text">Adopting Max from Makhanda SPCA was the best decision we ever made. The process was smooth, and the staff was incredibly helpful and supportive throughout.</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="../Images/user-regular-full.svg" alt="user-img" class ="user-img">
                        </div>
                        <div class="author-details">
                            <h4>Sarah Johnson</h4>
                            <p>Adopted Max in 2022</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <p class="testimonial-text">I've been volunteering at Makhanda SPCA for over a year now, and it's been an incredibly rewarding experience. The dedication of the staff to animal welfare is inspiring.</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="../Images/user-regular-full.svg" alt="user-img" class ="user-img">
                        </div>
                        <div class="author-details">
                            <h4>James Wilson</h4>
                            <p>Volunteer since 2021</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <p class="testimonial-text">When I found a injured stray dog, Makhanda SPCA responded immediately. Their compassion and professionalism helped save the dog's life and find it a loving home.</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <img src="../Images/user-regular-full.svg" alt="user-img" class ="user-img">
                        </div>
                        <div class="author-details">
                            <h4>Linda Martinez</h4>
                            <p>Community Member</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

     <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="section-title" style="text-align: center; margin-bottom: 50px;">
            <h2>Contact Us</h2>
            <p>If you have questions, concerns, or would like to get involved, we'd love to hear from you.</p>
        </div>
        
        <div class="contact-container">
            <div class="contact-form">
                <form action="../BE/contact.php" method="POST">
                    <div class="form-group">
                        <label class="form-label">Your Name</label>
                        <input type="text" class="form-input" placeholder="Enter your name">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-input" placeholder="Enter your email">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Message</label>
                        <textarea class="form-input" placeholder="Type your message here"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
            
            <div class="map">
            <!-- <img src="https://placehold.co/400x256/CBD7E1/000?text=Map+Location" alt="Map Placeholder" /> -->
             <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3333.979076634715!2d26.495664375972645!3d-33.319362473441664!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1e645ddb58a81999%3A0x626cd8eebd707ce8!2sS.P.C.A%20Grahamstown!5e0!3m2!1sen!2sza!4v1757187415639!5m2!1sen!2sza" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
    </section>
    
   <footer class="footer">
        <div class="footer-container">
        <!-- Logo and Tagline -->
        <div class="footer-branding">
            <img src="../Images/White Logo.PNG" alt="../Images/Black Logo.PNG" class="footer-logo" />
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
                <li><a href="communityEngagement(client).php#contact-us">Apply to Volunteer</a></li>            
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
            <a href="https://www.facebook.com/people/SPCA-Grahamstown/100064594333555/"><img src="../Images/facebook.png"/></a>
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

        document.addEventListener('DOMContentLoaded', function() {
            // Add video fallback if video doesn't load
            const video = document.querySelector('.hero-video');
            video.addEventListener('error', function() {
                document.querySelector('.video-placeholder').style.zIndex = '-1';
                document.querySelector('.hero-overlay').style.backgroundColor = 'rgba(0,0,0,0.6)';
            });
        });
    </script>
</body>
</html>