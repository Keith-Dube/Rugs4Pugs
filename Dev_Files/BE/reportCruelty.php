<?php
require_once("connection.php");

if (isset($_POST['submit'])) {
    $date = $_POST['Date'];
    $time = $_POST['Time'];
    $description = $_POST['Description'];
    $severity = $_POST['Severity'];
    $image = '';

    // get image details
    $extension = pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION);
    if (!in_array(strtolower($extension), ['jpg', 'jpeg', 'png'])) {
        echo "Invalid file type. Only JPG, JPEG, and PNG are allowed.";
        exit();
    } else {
        $_FILES['picture']['name'] = uniqid("evidence", true) . '.' . $extension;
    }

    $image = $_FILES['picture']['name'];
    $target = "../Evidence/" . basename($image);
    move_uploaded_file($_FILES['picture']['tmp_name'], $target);

    // Insert report into database
    $sql = "INSERT INTO crueltyreport (Date, Time, Description, Severity, Evidence) 
            VALUES ('$date', '$time', '$description', '$severity', '$image')";

    if ($conn->query($sql)) {
        echo "Cruelty report submitted successfully.";
        echo "<br><a href='../FE/index.php'>Return to Homepage</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
