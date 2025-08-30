<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animals</title>
</head>
<body>
    <table>
        <?php 
            require 'connection.php';
            $query = "SELECT * FROM animal WHERE Deleted IS FALSE";
            $result = $conn->query($query);
            if ($result->num_rows > 0){
                echo "<h2>Animal(s) In The System</h2>";
                echo "<table width = \"75%\">
                            <tr>
                                <th>Id Num</th>
                                <th>Name</th>
                                <th>Gender</th>
                                <th>Species</th>
                                <th>Breed</th>
                                <th>Age</th>
                                <th>Weight</th>
                                <th>Medically Cleared</th>
                                <th>Sterilised</th>
                                <th>Vaccinated</th>
                                <th>Update</th>
                                <th>Delete</th>
                            </tr>";
                while($row = $result->fetch_assoc()){?>
                    <tr>
                            <td><?php echo $row['AnimalID'] ?></td>
                            <td><?php echo $row['Name'] ?></td>
                            <td><?php echo $row['Sex'] ?></td>
                            <td><?php echo $row['Species'] ?></td>
                            <td><?php echo $row['Breed'] ?></td>
                            <td><?php echo $row['Age'] ?></td>
                            <td><?php echo $row['Weight'] ?></td>
                            <td><?php echo $row['MedicallyCleared'] ?></td>
                            <td><?php echo $row['Sterilised'] ?></td>
                            <td><?php echo $row['Vaccinated'] ?></td>
                            <td>
                                <a href = "updateRecords.php?AnimalID=<?php echo $row['AnimalID'] ?>"><button>Update</button></a>
                            </td>
                            <td>
                                <a href ="deleteRecords.php?AnimalID=<?php echo $row['AnimalID'] ?>"><input type = button value = "Delete" onclick="return confirm('Are you sure you want to delete this record?')"></a>
                            </td>
                          </tr>
                <?php }
            }
            else{
                echo "<p>No records found</p>";
            }
           
            $conn->close();
            echo "</table><br>";

            echo "<br><a href = \"../HTML/Intake.html\"><button>Add an animal</button></a><br>
            <br><a href = \"../HTML/registerStaff.html\"><button>Add a staff member</button></a><br>
            <br><a href = \"notifications.php\"><button>View Notifications</button></a><br>
            <br><a href = \"viewAnimals.php\"><button>View Animals</button></a><br>
            <br><a href = \"../HTML/searchAnimal.html\"><button>Search Animal</button></a><br>
            <br><a href = \"viewDonations.php\"><button>View Donations</button></a><br>
            <br><a href = \"viewArchive.php\"><button>View Archives</button></a><br>
            <br><a href = \"viewLogs.php\"><button>View Logs</button></a>";
        ?>
    </table>
</body>
</html>