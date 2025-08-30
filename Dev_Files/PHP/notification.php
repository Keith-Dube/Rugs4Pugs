<?php
    require("connection.php");
    session_start();
    $not_id = $_GET['not_id'];
    $query = "SELECT * FROM notification WHERE NotificationID = {$not_id}";
    $res = $conn->query($query);
    if(!$res){
        echo "ihhhh chief?????";
    }
    else{
        $row = $res->fetch_assoc();
        /*output notification in the form
        Title
        message
        relevant link depending on TYPE of the notification
        - add animal / cruelty report: 1
        - acknowledge donation: 2
        - screen adoption application: 3
        - screen volunteer application: 4
        */
        $lnk;
        switch($row['Type']){
            case 1:
                $lnk = "<a href = \"../HTML/Intake.html\">Add an animal</a>";
                break;
            case 2:
                $lnk = "<a href = \"viewDonations.php\">View Donations</a>";
                break;
            case 3:
                $lnk = "<a href = \"../HTML/Adoption.html\">Add an animal</a>";
                break;
            case 4:
                //Apply to volunteer
                $lnk = "<a href = \"../HTML/registerStaff.html\">Add a staff member</a>";
                break;
            default:
            echo "ihhhhh chief???? the notification exists mos";
                break;

        }
        //depending on the type, display the "from" part
        echo "<h2>{$row['Title']}</h2><br><br>
        <h3>{$row['Date']}</h3><br><br>
        <p>{$row['Message']}</p><br><br>
        <h3>From: {$row['Sender']}</h3><br><br>
        <p>{$lnk}</p>";
        //echo links to go back to admin index etc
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
    }


?>