<?php 
    session_start();
    if (!(isset($_SESSION['username']) && $_SESSION['role'] == 'Admin')) {
        header("Location: ../HTML/loginForm.php");
        exit();
    } 
    include '../PHP/connection.php';

    $id = $_GET['AnimalID'];
    $query = "SELECT * FROM animal WHERE AnimalID = '$id'";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();

    if (isset($_POST['update'])){
        $id = $_REQUEST['AnimalID'];
        $Name = $_REQUEST['Name'];
        $gender = $_REQUEST['Gender'];
        $species = $_REQUEST['Species'];
        $breed = $_REQUEST['Breed'];
        $age = $_REQUEST['Age'];
        $weight = $_REQUEST['Weight'];
        $ME = $_REQUEST['MedicallyCleared'];
        $sterilised = $_REQUEST['Sterilised'];
        $vaccinated = $_REQUEST['Vaccinated'];

        $update_query = "UPDATE animal SET Name = '$Name',
                         Sex = '$gender',
                         Species = '$species',
                         Breed = '$breed',
                         Age = '$age',
                         Weight = '$weight',
                         MedicallyCleared = '$ME',
                         Sterilised = '$sterilised',
                         Vaccinated = '$vaccinated'
                         WHERE AnimalID = '$id'";
        //echo $update_query;
        $update_result = $conn->query($update_query);
        if ($update_result){
            header("Location:viewAnimals.php");
            
        }
        else{
            echo "<script>alert('Record update failed. Retry')</scripts>";
            header("Location:viewAnimals.php");
        }
    }
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Animal Details</title>
</head>
<body>
    <h2>Update Animal Details</h2>
    <hr>
    <form action = "updateRecords.php?AnimalID=<?php echo $row['AnimalID'] ?>" method = "post">
        <table width = 25% >
            <tr>
                <td>ID Number: </td>
                <td><input type = "text" id = "AnimalID" name = "AnimalID" disabled value ="<?php echo $row['AnimalID'];?>"></td>
            </tr>
            <tr>
                <td>Name: </td>
                <td><input type = "text" id = "Name" name = "Name" value = "<?php echo $row['Name'];?>"></td>
            </tr>
            <tr>
                <td>Gender: </td>
                <td><input type = "text" id = "Gender" name = "Gender" value = "<?php echo $row['Sex'];?>"></td>
            </tr>
            <tr>
                <td>Species: </td>
                <td><input type = "text" id = "Species" name = "Species" value = "<?php echo $row['Species'];?>"></td>
            </tr>
            <tr>
                <td>Breed: </td>
                <td><input type = "text" id = "Breed" name = "Breed" value = "<?php echo $row['Breed'];?>"></td>
            </tr>
            <tr>
                <td>Age: </td>
                <td><input type = "text" id = "Age" name = "Age" size = "4" value = "<?php echo $row['Age'];?>"></td>
            </tr>
            <tr>
                <td>Weight: </td>
                <td><input type = "text" id = "Weight" name = "Weight" size = "4" value = "<?php echo $row['Weight'];?>"></td>
            </tr>
            <tr>
                <td>Medically Cleared: </td>
                <td><input type = "text" id = "MedicallyCleared" name = "MedicallyCleared" size = "4" value = "<?php echo $row['MedicallyCleared'];?>"></td>
            </tr>
            <tr>
                <td>Sterilised: </td>
                <td><input type = "text" id = "Sterilised" name = "Sterilised" size = "4" value = "<?php echo $row['Sterilised'];?>"></td>
            </tr>
            <tr>
                <td>Vaccinated: </td>
                <td><input type = "text" id = "Vaccinated" name = "Vaccinated" size = "4" value = "<?php echo $row['Vaccinated'];?>"></td>
            </tr>
        </table>
        <input type = "submit" value="Update" name = "update">
    </form>
    <hr>
</body>
</html>