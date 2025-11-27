<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <input type="text" name="stuff" placeholder="Search">
        <input type="submit" value="search">

        <!-- <input type="number" value="0" required> -->
    </form>
    <table>
        <tr><th>ID</th><th>Name</th><th>Species</th><th>Deleted</th></tr>
        <?php
            include '../../BE/connection.php';
            if (isset($_POST['stuff'])) {
                $search = $_POST['stuff'];//real_escape_string($_POST['stuff']);
                $sql = "SELECT * FROM animal WHERE (Deleted = FALSE) ";
                $sql .= " AND (Name LIKE '%$search%' OR Species LIKE '%$search%' OR Breed LIKE '%$search%' OR AnimalID LIKE '%$search%')";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                        <td>{$row['AnimalID']}</td>
                        <td>{$row['Name']}</td>
                        <td>{$row['Species']}</td>
                        <td>{$row['Deleted']}</td>
                      </tr>";
                    }
                } else {
                    echo "Error: ". $conn->connect_error;
                }
            }
        ?>
    </table>
</body>
</html>