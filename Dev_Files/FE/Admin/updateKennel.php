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
        //get old kennel and new kennel
        $get_old = "SELECT KennelID FROM animalallocation WHERE AnimalID = '$animal'";;
        $old_ken = $conn->query($get_old)->fetch_assoc()['KennelID'];
        $new_ken = $_REQUEST['new_ken'];
        $remove = "UPDATE kennel SET NumOccupants = (NumOccupants - 1) WHERE KennelID = $old_ken";
        $add = "UPDATE kennel SET NumOccupants = (NumOccupants + 1) WHERE KennelID = $new_ken";
        $r1 = $conn->query($remove);
        if($r1){
            //animal removed from old kennel
            $get_al = "SELECT AllocationID FROM animalallocation WHERE AnimalID ='$animal'";
            $old_id = $conn->query($get_al)->fetch_assoc()['AllocationID'];
            $delete = "DELETE FROM animalallocation WHERE AllocationID = $old_id";
            $r2 = $conn->query($delete);
            if($r2){
                //allocation record deleted
                $insert = "INSERT INTO animalallocation (`UserID(Admin)`, AnimalID, KennelID) 
                VALUES ('$adm','$animal',$new_ken)";
                $r3 = $conn->query($insert);
                if($r3){
                    //new record created
                    $r4 = $conn->query($add);
                    if($r4){
                        //add animal to new kennel
                        header("Location: AnimalManagement.php");
                    }
                    else{
                        echo "<script>alert('did not increment');</script>";
                    }
                }
                else{
                    echo "<script>alert('allocation failed');</script>";
                }
            }
            else{
                echo "<script>alert('did not delete record');</script>";
            }
        }
        else{
            echo "<script>alert('did not remove');</script>";
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Animal Allocation</title>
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
            echo "<li><a href='kennelManagement.php'> Kennel Management</a></li>";
            echo "<li><a href='../notifications.php'> Inventory</a></li>";
          }
        ?>        
        <li><a href="reports.php"> Reports & Analytics</a></li>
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
                <h1>Update Animal Allocation</h1>
            </header>
        </div>
    </section>
  <main class="main">
        <div>
            <section id="animal-intake">
                
                <form action = 'updateKennel.php?animal=<?php echo $_GET['animal']; ?>' method = "post">
                    <!-- Allocation Information -->
                    <fieldset>
                        <legend>Allocation Details</legend>
                        <div class="grid">
                            <div>
                                <label for="old_ken">Old Kennel</label>
                                <?php
                                    $an = $_GET['animal'];
                                    $get_old_ken = "SELECT KennelID FROM animalallocation WHERE AnimalID = '$an'";
                                    $old_ken = $conn->query($get_old_ken)->fetch_assoc()['KennelID'];
                                ?>
                                <input type = "number" id = "AnimalID" name = "old_ken" disabled value = <?php echo "$old_ken";?> >
                                <?php
                                    $find = "SELECT Species FROM animal WHERE AnimalID = '$an'";
                                    $temp_res = $conn->query($find);
                                    if(!$temp_res){
                                        echo "<script>alert('Bakaaaaaaa');</script>";
                                    }
                                    else{
                                        $type = $temp_res->fetch_assoc()['Species'];
                                        $query = "SELECT KennelID FROM kennel WHERE Type = '$type' AND NumOccupants < Capacity AND KennelID <> $old_ken";
                                        $res = $conn->query($query);
                                        if(!$res){
                                            echo "<script>alert('No available kennels for this type of animal');</script>";
                                            header("Location: AnimalManagement.php");
                                        }
                                        else{?>
                                            <label for="kennel_id">New Kennel</label>
                                            <select id="species" name="new_ken">
                                            <option value="">Select Kennel</option>
                                        <?php
                                            while($row = $res->fetch_assoc()){
                                            echo "<option value = \"{$row['KennelID']}\">{$row['KennelID']}</option>";
                                            } ?>
                                            </select>
                                    <?php
                                        }   
                                    }
                                ?>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Buttons -->
                    <div class="form-actions">
                        <button type="submit" class="form-btn" name = 'submit'>Change Kennel</button> 
                    </div>
                </form>
                <a href = "updateAnimal.php?AnimalID=<?php echo "$an"; ?>"><button class="form-btn">Back</button></a>
            </section>
        </div>
    </main>
</body>
