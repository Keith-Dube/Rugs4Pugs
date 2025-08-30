<?php
    session_start();
    if (!(isset($_SESSION['username']) && $_SESSION['role'] == 'Admin')) {
        header("Location: ../HTML/loginForm.php");
        exit();
    } 
    include '../PHP/connection.php';
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Logs</title>
</head>
<body>
    <table>
        <?php 
            require 'connection.php';
            $query = "SELECT * FROM userlogs ";
            $result = $conn->query($query);
            echo "<h2>User Logs</h2>";
            if ($result->num_rows > 0){  
                echo "<table width = \"75%\">
                            <tr>
                                <th>User ID</th>
                                <th>Timestamp</th>
                            </tr>";
                while($row = $result->fetch_assoc()){?>
                    <tr>
                            <td><?php echo $row['UserID'] ?></td>
                            <td><?php echo $row['Timestamp'] ?></td>
                          </tr>
                <?php }
            }
            else{
                echo "<p>No logs</p>";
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