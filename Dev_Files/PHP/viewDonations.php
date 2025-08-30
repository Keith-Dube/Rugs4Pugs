<?php
    session_start();
    if (!(isset($_SESSION['username']) && $_SESSION['role'] == 'Admin')) {
        header("Location: ../HTML/loginForm.php");
        exit();
    } 
    include '../PHP/connection.php';
?>

<!DOCTYPE html>
<html>
    <head>
        <title>View Donations</title>
        <style>
            nav {
                padding: 0 20px;
                border-radius: 10px;
                background-color: white;
            }

            ul {
                list-style: none;
                display: flex;
                align-items: center;
                justify-content: flex-start;
                height: 60px;
                gap: 50px
            }

            .nav-links {
                text-decoration: none;
            }
        </style>
    </head>
    <body>
        <header>
            <h1>View Donations</h1>
            <nav>
            <ul>
                <li><a href="#" class="nav-links">Home</a></li>
                <li><a href="#" class="nav-links">Adopt</a></li>
                <li><a href="#" class="nav-links">Contact Us</a></li>
            </ul>
            </nav>
        </header>
        <hr>
        <?php
            include 'connection.php';

            $acknowledged = isset($_POST['acknowledged']) ? 1 : 0;
            if (isset($_POST['update'])) {
                $donationID = $_POST['update'];
                $updateSql = "UPDATE donation SET Acknowledged = $acknowledged WHERE DonationID = $donationID";
                if ($conn->query($updateSql) == TRUE) {
                    echo "<script>alert('Donation acknowledged successfully.');</script>";
                } else {
                    echo "<script>alert('Error updating donation.');</script>";
                }
            }

            $sql = "SELECT * FROM donation";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<table>";
                    echo "<tr>";
                    echo "<th>ID</th><th>Username</th><th>Amount</th><th>Date</th><th>Acknowledged</th><th>Action</th>";
                    echo "</tr>";
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['DonationID'] . "</td>";
                        echo "<td>" . $row['DonorID'] . "</td>";
                        echo "<td> ZAR " . $row['Amount'] . "</td>";
                        echo "<td>" . date('Y-m-d', strtotime($row['Date'])) . "</td>";
                        echo "<td>" . ($row['Acknowledged'] ? 'Yes' : 'No') . "</td>";
                        echo "<td><a href=\"viewDonations.php?id=" . $row['DonationID'] . "\">Acknowledge</a></td>";
                        echo "</tr>";
                    }
                    echo "</tr>";
                echo "</table>";
            } else {
                echo "No donations found.";
            }
        ?>
    </body>
</html>

<?php
    // Acknowledge donation
    if (isset($_GET['id'])) {
        $donationID = $_GET['id'];
        $acknowledgeSql = "UPDATE donation SET Acknowledged = 1 WHERE DonationID = $donationID";
        if ($conn->query($acknowledgeSql) === TRUE) {
            echo "<script>alert('Donation acknowledged successfully.');</script>";
            header("Location: viewDonations.php");
            exit();
        } else {
            echo "<script>alert('Error acknowledging donation.');</script>";
            header("Location: viewDonations.php");
            exit();
        }
    }
?>