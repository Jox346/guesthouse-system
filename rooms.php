<?php
include 'database/connection.php';

$sql = "SELECT * FROM rooms";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Rooms</title>
</head>

<body>

    <h1>Available Rooms</h1>

    // Display the data in a tableA
    <table border="1" cellpadding="10">

        <tr>
            <th>Room Number</th>
            <th>Room Type</th>
            <th>Price</th>
            <th>Status</th>
        </tr>

        <?php

        // Fetch and display the data from the database
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['room_number'] . "</td>";
            echo "<td>" . $row['room_type'] . "</td>";
            echo "<td>" . $row['price'] . "</td>";
            echo "<td>" . $row['status'] . "</td>";
            echo "</tr>";
        }

        ?>

    </table>

</body>

</html>ody>

</html>