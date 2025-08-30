<?php
    require("connection.php");
    //get user ID
    session_start();
    $id = $_SESSION['username'];
    $query = "SELECT * FROM notification WHERE UserID = '$id' ORDER BY Date DESC"; //might want to order by date descending
    $res = $conn->query($query);
    echo "<table>";
    while($row = $res->fetch_assoc()){
        echo "<tr><a href = \"notification.php?not_id={$row['NotificationID']}\"><h3>{$row['Title']}</h3><p>{$row['Date']}</p></a></tr>";
    }
    echo "</table>";


    //echo other links 
    //check what user type in session is to display relevant links
    /*
    echo "<br><a href = \"../HTML/Intake.html\"><button>Add an animal</button></a><br>
            <br><a href = \"../HTML/registerStaff.html\"><button>Add a staff member</button></a><br>
            <br><a href = \"notifications.php\"><button>View Notifications</button></a><br>
            <br><a href = \"viewAnimals.php\"><button>View Animals</button></a><br>
            <br><a href = \"../HTML/searchAnimal.html\"><button>Search Animal</button></a><br>
            <br><a href = \"viewDonations.php\"><button>View Donations</button></a><br>
            <br><a href = \"viewArchive.php\"><button>View Archives</button></a>";

    */
    $conn->close();
?>