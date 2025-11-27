<?php 
    require '../BE/connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rugs4Pugs | Adopt a Pet</title>
    <link rel="stylesheet" href="../CSS/publicAnimals.css">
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
                <li><a href="index.php">Home</a></li>
                <li><a href="About.html">About Us</a></li>
                <li><a href="index.php#services">Services</a></li>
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

    <section id="hero" class="hero-section">
        <video autoplay muted loop playsinline class="hero-video">
            <source src="../Videos/New Bestfriend.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        
        <!-- Video placeholder in case video doesn't load -->
        <div class="video-placeholder"></div>

        <div class="hero-overlay"></div>

        <div class="hero-content">
            <h1 class="hero-title">Find Your New Best Friend!</h1>
            <p class="hero-subtitle">Adopt, Don't Shop - Give a Loving Home to a Rescue Pet</p>
        </div>
    </section>


    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Title -->
        <div class="section-title">
            <p>Browse our adorable animals looking for their forever homes</p>
        </div>

        <!-- Filter Section -->
            <section class="filter-section">
                <div class="filter-header">
                <h3>Filter Animals</h3>
                <span id="results-count">
                <?php 
                    $displayMsg = "Displaying All Animals";
                    if (!empty($_GET['species'])) {
                        $displayMsg = "Displaying Records for {$_GET['species']}s";
                    }
                    if (!empty($_GET['search'])) {
                        $searchTerm = htmlspecialchars($_GET['search']);
                        $displayMsg = "Search Results for '$searchTerm'";
                    }

                    // Apply filters if "Apply Filters" pressed
                    if (isset($_GET['apply'])) {
                        // Age filter
                        if (!empty($_GET['age'])) {
                            $ageFilter = $_GET['age'];
                            $displayMsg .= " (Age: $ageFilter)";
                        }

                        // Breed filter
                        if (!empty($_GET['breed'])) {
                            $status = $conn->real_escape_string($_GET['breed']);
                            $displayMsg .= " (Breed: $status)";
                        }

                        // Sterilisation filter
                        if (!empty($_GET['sterilization'])) {
                            $status = $conn->real_escape_string($_GET['sterilization']);
                            $displayMsg .= " (Sterilisation: $status)";
                        }
                        // Vaccination filter
                        if (!empty($_GET['vaccination'])){
                            $status = $conn->real_escape_string($_GET['vaccination']);
                            $displayMsg .= " (Vaccination: $status)";
                        }
                        }

                    echo $displayMsg;
                ?>
                </span>
                </div>
                <form method="get" name = "myForm" id="myForm">
                <div class="filter-grid">
                
                    <div class="search-group">
                        <label for="search">Search</label>
                        <input name = "search" type="text" id="search" placeholder="Enter animal name, species, breed...">
                    </div>
                    
                    <div class="filter-group">
                        <label for="species">Species</label>
                        <select id="species" name = "species">
                            <option value="">All Species</option>
                            <option value="Dog">Dogs</option>
                            <option value="Cat">Cats</option>   
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="breed">Breed</label>
                        <select id="breed" name ="breed">
                            <option value="">Any Breed</option>
                            <?php 
                                $query = "SELECT Breed FROM animal GROUP BY Breed ORDER BY Breed ASC";
                                $res = $conn->query($query);
                                while($row = $res->fetch_assoc()){
                                    echo "<option value = \"{$row['Breed']}\">{$row['Breed']}</option>";
                                }
                            ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="age">Age</label>
                        <select id="age" name = "age">
                            <option value="">Any Age</option>
                            <option value="puppy">Puppy/Kitten (0-1 yr)</option>
                            <option value="young">Young (1-3 yrs)</option>
                            <option value="adult">Adult (3-8 yrs)</option>
                            <option value="senior">Senior (8+ yrs)</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="vaccination">Vaccination Status</label>
                        <select id="vaccination" name="vaccination">
                            <option value="">Any Status</option>
                            <option value="Yes">Vaccinated</option>
                            <option value="No">Not Vaccinated</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="sterilization">Sterilization Status</label>
                        <select id="sterilization" name = "sterilization">
                            <option value="">Any Status</option>
                            <option value="Yes">Sterilized</option>
                            <option value="No">Not Sterilized</option>
                        </select>
                    </div>
                </div>
                
                <div class="filter-actions">
                    <button type = "submit" class="btn btn-primary" name = "apply" id="apply-filters">Apply Filters</button>
                    <button type = "submit" class="btn btn-outline" name="reset" id="reset-filters">Reset Filters</button>
                </div>
            </form>
            </section>
         
            


        <!-- Animals Grid -->
        <section>
            <div class="animals-grid" id="animals-container">
                     <?php 
                        $sql = "SELECT * FROM animal WHERE (Adopted = FALSE) AND (Deleted = FALSE) ";

                        //Apply filters here
                        if (isset($_GET['apply'])) {
                            if (!empty($_GET['species'])) {
                                $species = $conn->real_escape_string($_GET['species']);
                                $sql .= " AND Species = '$species'";
                            }

                            // Breed filter
                            if (!empty($_GET['breed'])) {
                                $status = $conn->real_escape_string($_GET['breed']);
                                $sql .= " AND Breed = '$status'";
                            }

                            // Age filter
                            if (!empty($_GET['age'])) {
                                $ageFilter = $_GET['age'];
                                switch ($ageFilter) {
                                    case "Baby":
                                    $sql .= " AND Age < 1";
                                    break;
                                    case "Young":
                                    $sql .= " AND Age >= 1 AND Age <= 3";
                                    break;
                                    case "Adult":
                                    $sql .= " AND Age >= 4 AND Age <= 7";
                                    break;
                                    case "Senior":
                                    $sql .= " AND Age >= 8";
                                    break;
                                }
                            }

                            // Sterilisation filter
                            if (!empty($_GET['sterilization'])) {
                                $status = $conn->real_escape_string($_GET['sterilization']);
                                $sql .= " AND Sterilised = '$status'";
                            }
                            // Vaccination filter
                            if (!empty($_GET['vaccination'])){
                            $status = $conn->real_escape_string($_GET['vaccination']);
                            $sql .= " AND Vaccinated = '$status'";
                            }

                        }
                        // Search filter
                        if (!empty($_GET['search'])) {
                            $search = $conn->real_escape_string($_GET['search']);
                            $sql .= " AND (Name LIKE '%$search%' OR Species LIKE '%$search%' OR Breed LIKE '%$search%')";
                        }

                        // Reset button → show all
                        if (isset($_GET['reset'])) {
                            $sql = "SELECT * FROM animal WHERE (Deleted = FALSE) AND (Adopted = FALSE) ";
                        }


                        $res = $conn->query($sql);
                        if($res->num_rows == 0){
                            echo "<div class=\"no-results\">No animals match your filters. Try adjusting your search criteria.</div>";
                        }
                        else{
                            $countSql = $sql; 
                            $countRes = $conn->query($countSql);
                            $totalRecords = $countRes->num_rows;

                            $recordsPerPage = 6;
                            $totalPages = ceil($totalRecords / $recordsPerPage);
                            $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                            if ($currentPage < 1) $currentPage = 1;
                            if ($currentPage > $totalPages) $currentPage = $totalPages;

                            $startRecord = ($currentPage - 1) * $recordsPerPage;

                            $sql .= " LIMIT $recordsPerPage OFFSET $startRecord";
                            $res = $conn->query($sql);

                            if ($res->num_rows == 0) {
                                echo "<div class=\"no-results\">No animals match your filters. Try adjusting your search criteria.</div>";
                            } else {
                                while ($row = $res->fetch_assoc()) {
                                    echo "
                                    <div class=\"animal-card\">
                                        <div class=\"animal-image\">
                                            <img src=\"../AnimalImages/{$row['Image']}\" alt=\"Animal Image here\" class=\"animal-img\"/>
                                        </div>
                                        <div class=\"animal-details\">
                                            <h3 class=\"animal-name\">{$row['Name']}</h3>
                                            <p class=\"animal-breed\">{$row['Breed']}</p>
                                            <div class=\"animal-info\">
                                                <span>{$row['Species']}</span>
                                                <span>{$row['Age']}</span>
                                                <span>";
                                                    echo ($row['Vaccinated'] == 'TRUE') ? "Vaccinated" : "Not Vaccinated";
                                                echo "</span>
                                                <span>";
                                                    echo ($row['Sterilised'] == 'TRUE') ? "Sterilized" : "Not Sterilized";
                                                echo "</span>
                                            </div>
                                            <p class=\"animal-description\">{$row['Description']}</p>
                                            <div class=\"animal-actions\">
                                                <a href=\"../BE/login.php?action=a\">
                                                    <button class=\"btn btn-primary apply-adopt\" 
                                                            onclick=\"return confirm('Keep your pet name in mind :)');\">
                                                        Apply to Adopt
                                                    </button>
                                                </a>
                                            </div>
                                        </div>
                                    </div>";
                                }
                            }

                            // Pagination buttons
                            echo "<div class=\"pagination\">";
                            for ($i = 1; $i <= $totalPages; $i++) {
                                $activeClass = ($i == $currentPage) ? 'active' : '';
                                echo "<a href=\"?page=$i\" class=\"btn-pagination $activeClass\">$i</a> ";
                            }
                            echo "</div>";

                            
                    }
                    ?>



                    
                <!-- Animal cards will be generated here -->
            </div>

            
        </section>
    </div>

    <!-- Footer -->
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