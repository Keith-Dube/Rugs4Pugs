<?php 
    session_start();
    if (!(isset($_SESSION['username']) && ($_SESSION['role'] == 'Admin'))) {
      header("Location: ../loginForm.php");
      exit();
    } 
    require "../../BE/connection.php";
    if(isset($_POST['submit'])){
        $animal = $_GET['animal'];
        $adm = $_SESSION['username'];
        $kennel = $_POST['kennel_id'];
        $insert = "INSERT INTO animalallocation (`UserID(Admin)`, AnimalID, KennelID) 
        VALUES ('$adm','$animal',$kennel)";
        $result = $conn->query($insert);
        if($result){
            $add = "UPDATE kennel SET NumOccupants = NumOccupants + 1 WHERE KennelID = '$kennel'";
            $res1 = $conn->query($add);
            if(!$res1){
                echo "<script>alert('Yeah neh');</script>";
            }
            else{
                header("Location: AnimalManagement.php");
            } 
        }
        else{
            echo "<script>alert('Allocation failed');</script>";
        }
    } 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assign Animal to Kennel</title>
  <link rel="stylesheet" href="../../CSS/addTreatment.css">
</head>
<body>

  <!-- Sidebar Navigation -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <h2>Rug4Pugs</h2>
      <img src="../../Images/White logo.PNG" alt="Logo">
    </div>
    <nav>
      <ul>
        <li><a href="AdminIndex.php" class="active"> Dashboard</a></li>
        <li><a href="AnimalManagement.php"> Animal Management</a></li>
        <li><a href="../medicalRecords.php"> Medical Records</a></li>
        <li><a href="../CrueltyReportingDash.php"> Cruelty Reports</a></li>
        <?php
          if ($_SESSION['role'] == "Admin"){
            echo "<li><a href='userManagement.php'> User/Role Management</a></li>";
            echo "<li><a href='viewDonations.php'> Donations & Sponsors</a></li>";
          }
        ?>        
        <li><a href="reports.php"> Reports & Analytics</a></li>
        <li><a href="../notifications.php"> Notifications</a></li>
      </ul>
    </nav>
    <div class="current-user">
        <div><img src="../../Images/pochita.jpg" alt="../../Images/jake.jpg"></div>
        <div><?= "<p> {$_SESSION['name']} {$_SESSION['surname']} </p>" ?>
            <?php echo "<p> {$_SESSION['username']} </p>"; ?>
            <a href = '../../BE/logout.php'><input type='button' class="add-animal-btn" name = "logout" value='logout'></a>
        </div>
    </div>
  </aside>

  <!-- Main Content -->
   <section class="admin-header">
        <div>
            <header class="header">
                <h1>Assign Animal to Kennel</h1>
            </header>
        </div>
    </section>
  <main class="main">
        <div>
            <section id="animal-intake">
                
                <form action = 'assignAnimal.php?animal=<?php echo $_GET['animal']; ?>' method = "post">
                    <!-- Allocation Information -->
                    <fieldset>
                        <legend>Allocation Details</legend>
                        <div class="grid">
                            <div>
                                <label for="kennel_id">Kennel ID</label>
                                <?php 
                                    $an = $_GET['animal'];
                                    $find = "SELECT Species FROM animal WHERE AnimalID = '$an'";
                                    $temp_res = $conn->query($find);
                                    $type = $temp_res->fetch_assoc()['Species'];
                                    $query = "SELECT KennelID FROM kennel WHERE Type = '$type' AND NumOccupants < Capacity";
                                    $res = $conn->query($query);
                                    if($res->num_rows >0){
                                    ?>
                                        <select id="species" name="kennel_id">
                                            <option value="">Select Kennel</option>
                                            <?php
                                                while($row = $res->fetch_assoc()){
                                                echo "<option value = \"{$row['KennelID']}\">{$row['KennelID']}</option>";
                                                }
                                     ?>
                                        </select>
                                     <?php } 
                                     else{
                                        echo "<input type = \"text\" disabled value = \"No available kennels!\">";
                                     }
                                     ?>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Buttons -->
                    <div class="form-actions">
                        <button type="submit" class="form-btn" name = 'submit'>Assign Animal</button>
                        <a href = "updateAnimal.php?AnimalID=<?php echo "$an"; ?>">Back</a>
                    </div>
                </form>
            </section>
        </div>
    </main>
</body>
