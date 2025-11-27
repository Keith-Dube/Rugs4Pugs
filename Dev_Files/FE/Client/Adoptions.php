<?php
session_start();
if (!(isset($_SESSION['role']) && ($_SESSION['role'] == 'Client'))) {
    header("Location: ../loginForm.php");
    exit();
  } 
  require '../../BE/connection.php';
  $error = $_GET['error'] ?? '';
  
  if (!empty($error)) {
      echo "<script>alert('" . htmlspecialchars($error) . "');</script>";
  }

  $success = $_GET['success'] ?? '';
    if (!empty($success)) {
        echo "<script>alert('" . addslashes($success) . "');</script>";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rugs4Pugs - Adopt a Pet</title>
    <link rel="stylesheet" href="../../CSS/Adoptions.css">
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
                <li><a href="../Client/Adoptions.php" class="active">Adopt</a></li>
                <li><a href="../Client/Applications.php">My Applications</a></li>
                <li><a href="../Client/Donations.php">Donations</a></li>
                <li><a href="../Client/Profile.php">Profile</a></li>
                <li><a href="../../BE/logout.php" class="logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Title -->
        <div class="section-title">
            <h2>Find Your New Best Friend</h2>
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
                        $paginationSql = "SELECT COUNT(*) AS total FROM animal WHERE (Adopted = FALSE) AND (Deleted = FALSE) ";
                        //Apply filters here
                        if (isset($_GET['apply'])) {
                            if (!empty($_GET['species'])) {
                                $species = $conn->real_escape_string($_GET['species']);
                                $sql .= " AND Species = '$species'";
                                $paginationSql .= " AND Species = '$species'";
                            }

                            // Breed filter
                            if (!empty($_GET['breed'])) {
                                $status = $conn->real_escape_string($_GET['breed']);
                                $sql .= " AND Breed = '$status'";
                                $paginationSql .= " AND Breed = '$status'";
                            }

                            // Age filter
                            if (!empty($_GET['age'])) {
                                $ageFilter = $_GET['age'];
                                switch ($ageFilter) {
                                    case "Baby":
                                    $sql .= " AND Age < 1";
                                    $paginationSql .= " AND Age < 1";
                                    break;
                                    case "Young":
                                    $sql .= " AND Age >= 1 AND Age <= 3";
                                    $paginationSql .= " AND Age >= 1 AND Age <= 3";
                                    break;
                                    case "Adult":
                                    $sql .= " AND Age >= 4 AND Age <= 7";
                                    $paginationSql .= " AND Age >= 4 AND Age <= 7";
                                    break;
                                    case "Senior":
                                    $sql .= " AND Age >= 8";
                                    $paginationSql .= " AND Age >= 8";
                                    break;
                                }
                            }

                            // Sterilisation filter
                            if (!empty($_GET['sterilization'])) {
                                $status = $conn->real_escape_string($_GET['sterilization']);
                                $sql .= " AND Sterilised = '$status'";
                                $paginationSql .= " AND Sterilised = '$status'";
                            }
                            // Vaccination filter
                            if (!empty($_GET['vaccination'])){
                            $status = $conn->real_escape_string($_GET['vaccination']);
                            $sql .= " AND Vaccinated = '$status'";
                            $paginationSql .= " AND Vaccinated = '$status'";
                            }

                        }
                        // Search filter
                        if (!empty($_GET['search'])) {
                            $search = $conn->real_escape_string($_GET['search']);
                            $sql .= " AND (Name LIKE '%$search%' OR Species LIKE '%$search%' OR Breed LIKE '%$search%')";
                            $paginationSql .= " AND (Name LIKE '%$search%' OR Species LIKE '%$search%' OR Breed LIKE '%$search%')";
                        }

                        // Reset button → show all
                        if (isset($_GET['reset'])) {
                            $sql = "SELECT * FROM animal WHERE (Deleted = FALSE) AND (Adopted = FALSE) ";
                            $paginationSql .= "SELECT * FROM animal WHERE (Deleted = FALSE) AND (Adopted = FALSE) ";
                        }

                        $limit = 6; // number of records per page
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        if ($page < 1) $page = 1;

                        $offset = ($page - 1) * $limit;

                        // --- Count total records ---
                        
                        $resultCount = $conn->query($paginationSql);
                        $rowCount = $resultCount->fetch_assoc();
                        $totalRecords = $rowCount['total'];
                        $totalPages = ceil($totalRecords / $limit);

                        $sql .= " LIMIT $offset, $limit";


                        $res = $conn->query($sql);
                        if($res->num_rows == 0){
                            echo "<div class=\"no-results\">No animals match your filters. Try adjusting your search criteria.</div>";
                        }
                        else{

                            $res = $conn->query($sql);

                            if ($res->num_rows == 0) {
                                echo "<div class=\"no-results\">No animals match your filters. Try adjusting your search criteria.</div>";
                            } else {
                                while ($row = $res->fetch_assoc()) {
                                    echo "
                                    <div class=\"animal-card\">
                                        <div class=\"animal-image\">
                                            <img src=\"../../AnimalImages/{$row['Image']}\" alt=\"Animal Image here\" class=\"animal-img\"/>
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
                                                <a href=\"../../BE/apply.php?AnimalID={$row['AnimalID']}\">
                                                    <button class=\"btn btn-primary apply-adopt\" 
                                                            onclick=\"return confirm('Are you sure you want to proceed with this adoption?');\">
                                                        Apply to Adopt
                                                    </button>
                                                </a>
                                            </div>
                                        </div>
                                    </div>";
                                }
                            }
                            
                    }
                    $conn->close();
                    ?>



                    
                <!-- Animal cards will be generated here -->
            </div>
            <div class="page-info">
                <?php
                    if ($totalPages == 0) {
                        $totalPages = 1; // Ensure at least one page is shown
                    }
                    echo "Showing $page of $totalPages";
                ?>
        </div>
        
        <div class="pagination">
        <?php
            // --- Pagination Settings ---

        // --- Pagination Links ---
            if ($page > 1) {
                echo "<a class = \"btn-pagination\" href='?page=1'>&laquo; First</a> ";
                echo "<a class=\"btn-pagination\" href='?page=" . ($page - 1) . "'>Prev</a> ";
            }

            $maxLinks = 5;
            $start = max(1, $page - floor($maxLinks / 2));
            $end = min($totalPages, $start + $maxLinks - 1);

            if ($end - $start + 1 < $maxLinks) {
                $start = max(1, $end - $maxLinks + 1);
            }

            for ($i = $start; $i <= $end; $i++) {
                if ($i == $page) {
                    echo "<a class =\"btn-pagination-active\">$i</a> ";
                } else {
                    echo "<a class =\"btn-pagination\" href='?page=$i'>$i</a> ";
                }
            }

            if ($page < $totalPages) {
                echo "<a class=\"btn-pagination\" href='?page=" . ($page + 1) . "'>Next</a>";
                echo "<a class = \"btn-pagination\" href='?page=$totalPages'>Last &raquo;</a>";
            }
            ?>
        </div>

            
        </section>
    </div>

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
                <li><a href="../index.php#services">Services</a></li>
                <li><a href="Adoptions.php">Adoptable Pets</a></li>
                <li><a href="../CrueltyReportingClient.html">Report Cruelty</a></li>
                <li><a href="../communityEngagement(client).php#volunteer-application">Volunteer</a></li>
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