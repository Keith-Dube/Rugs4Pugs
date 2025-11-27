<?php
    session_start();
    if (!(isset($_SESSION['username'])) && ($_SESSION['role'] != 'Admin')) {
        header("Location: loginForm.php");
        exit();
    }
    include '../../BE/connection.php';

    $sql = "SELECT * FROM user WHERE UserID = '".$_GET['UserID']."'";

    $result = $conn->query($sql);
    if ($result) {
        $row = $result->fetch_assoc();
    }

    if (isset($_POST['update'])) {
        $name = $_POST['name'];
        $surname = $_POST['surname'];
        $number = $_POST['number'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);


        $update_sql = "UPDATE user SET Name='$name', 
                                       Surname='$surname', 
                                       PhoneNumber='$number', 
                                       email='$email', 
                                       password='$password'
                                       WHERE UserID='".$_GET['UserID']."'";
        
        if ($conn->query($update_sql) === TRUE) {
            header("Location: userManagement.php?success=User+details+updated+successfully:+".$row['UserID']);
        } else {
            header("Location: userManagement.php?error=Error+updating+record:+". $conn->error);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../CSS/reg.css">
    <link rel="icon" href="../../Images/White Logo.PNG" type="image/x-icon">
    <title>R4P | Edit User Details</title>
</head>
<body>
   <!-- Sidebar Navigation -->
    <div class="sidebar">
      <div class="sidebar-header">
          <div class="sidebar-logo">
              <img src="../../Images/Orange Logo.PNG" alt="SPCA Logo" class ="logo-img">
          </div>
          <div class="sidebar-brand">Rugs For Pugs<?php echo "<p>{$_SESSION['role']} </p>"; ?></div>
      </div>
            
      <ul class="sidebar-nav"> <!--start of nav-->
        <?php
            if ($_SESSION['role'] == "Admin"){   
                echo " <li class=\"nav-item\">
                            <a href=\"AdminIndex.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-chart-simple-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Dashboard</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"AnimalManagement.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-paw-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Animal Management</span>
                            </a>
                    </li>";
                echo "  <li class=\"nav-item\">
                        <a href=\"kennelManagement.php\" class=\"nav-link\">
                            <div class=\"nav-icon\">
                                <img src=\"../../Images/home.png\" class =\"dash-icon-img\">
                            </div>
                            <span class=\"nav-text\">Kennel Management</span>
                        </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"AdoptionManagement.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/stork.png\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Adoption Management</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"../medicalRecords.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-kit-medical-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Medical Records</span>
                            </a>";
                echo "  <li class=\"nav-item\">
                            <a href=\"../inventory.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/inventory.png\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Inventory</span>
                            </a>
                        </li>";
                echo "  </li>
                        <li class=\"nav-item\">
                            <a href=\"../CrueltyReportingDash.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-triangle-exclamation-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Cruelty Reports</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"viewDonations.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-hand-holding-dollar-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Donations & Sponsors</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"userManagement.php\" class=\"nav-link active\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-users-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">User Management</span>
                            </a>
                        </li>";
                echo "  <li class=\"nav-item\">
                            <a href=\"reports.php\" class=\"nav-link\">
                                <div class=\"nav-icon\">
                                    <img src=\"../../Images/dash-chart-pie-solid-full.svg\" class =\"dash-icon-img\">
                                </div>
                                <span class=\"nav-text\">Reports & Analytics</span>
                            </a>
                        </li>";
                    
            }

        ?>
      </ul> <!--end of nav-->
                
      <button class="toggle-sidebar">
          <img src="../../Images/circle-chevron-left-solid-full.svg" alt="exit" class="toggle-icon">
      </button>
    </div>


    <main class="main-content">
      <!-- Top Header -->
      <div class="top-header">
          <div class="page-header">
              <span class="header">Edit User Details</span>
          </div>
          
          <div class="user-menu">
              <div class="user-info">
                  <div class="user-avatar">AJ</div>
                  <div class="user-details">
                      <div class="user-name"><?= "<p> {$_SESSION['name']} {$_SESSION['surname']} </p>" ?> <?php echo "<p> {$_SESSION['username']} </p>"; ?></div>
                      <div class="user-role"><?php echo "<p> {$_SESSION['username']} </p>"; ?></div>
                  </div>
              </div>
              <a href = "../../BE/logout.php">
              <button class="logout-btn" onclick = "return confirm('Are you sure you want to logout?');">
                  <img src="../../Images/right-from-bracket-solid-full.svg" alt="exit" class="exit-icon"/>
              </button>
              </a>
          </div>
        </div>

         <section class="login-section">
        <div class="login-container">
            <form method="post" class="login-form">
                <h2>Edit Details</h2>
                <table>
                <tr><td class="label">Username</td> <td><input class="elements" type="text" placeholder="Username" name="username" value="<?=$row['UserID']?>" disabled></td></tr>
                <tr><td class="label">First Name</td> <td><input class="elements" type="text" placeholder="First Name" name="name" value="<?=$row['Name']?>" required></td></tr>
                <tr><td class="label">Surname</td> <td><input class="elements" type="text" placeholder="Surname" name="surname" value="<?=$row['Surname']?>" required></td></tr>
                <tr><td class="label">Phone Number</td> <td><input class="elements" type="tel" pattern="^0[0-9]{9}$" maxLength="10" placeholder="Phone Number" name="number" value="<?=$row['PhoneNumber']?>" required></td></tr>
                <tr><td class="label">Email</td> <td><input class="elements" type="email" placeholder="Email" name="email" value="<?=$row['email']?>" required></td></tr>
                <tr><td class="label">Password</td> <td><input class="elements" type="password" placeholder="Password" name="password" value="********"></td></tr>
                <?php
                    if ($_SESSION['role'] == 'Admin') {?>
                    <tr><td class="label">Role</td> <td><select name="role" class="elements">
                        <option value="Admin" <?php if ($row['Role'] == 'Admin') echo 'selected'; ?>>Admin</option>
                        <option value="Volunteer" <?php if ($row['Role'] == 'Volunteer') echo 'selected'; ?>>Volunteer</option>
                        <option value="Veterinarian" <?php if ($row['Role'] == 'Veterinarian') echo 'selected'; ?>>Veterinarian</option>
                        <option value="Client" <?php if ($row['Role'] == 'Client') echo 'selected'; ?>>Client</option>
                    </select></td></tr>
                    <?php } ?>
                <tr>
                    <td><input type="submit" name="update" value="Update" class="login-btn"></td>
                    <td><input type="reset" value="Reset" class="login-btn"></td>
                </tr>
                </table>
                <!-- <?=print_r($row);?> -->
            </form>
        </div>
    </section>
       <script>
          document.addEventListener('DOMContentLoaded', function() {
              // Toggle sidebar
              const sidebar = document.querySelector('.sidebar');
              const mainContent = document.querySelector('.main-content');
              const toggleButton = document.querySelector('.toggle-sidebar');
              const toggleIcon = toggleButton.querySelector('.toggle-icon'); 

              toggleButton.addEventListener('click', function() {
                  sidebar.classList.toggle('collapsed');
                  mainContent.classList.toggle('expanded');

                  // Swap the sidebar toggle icon (left arrow)
                  if (sidebar.classList.contains('collapsed')) {
                      toggleIcon.src = "../../Images/circle-chevron-left-solid-full.svg";
                  } else {
                      toggleIcon.src = "../../Images/circle-chevron-left-solid-full.svg";
                  }
              });
          });
        </script>

    </main>
</body>
</html>