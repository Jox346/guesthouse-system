<?php
include '../includes/header.php';
include '../database/connect.php';

$result = mysqli_query(
    $conn,
    "SELECT * FROM bookings"
);

?>

<h1>All Bookings</h1>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Guest</th>
        <th>Phone</th>
        <th>Room</th>
        <th>Check In</th>
        <th>Check Out</th>
    </tr>

    <?php

    while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <tr>

            <td>
                <?php echo $row['booking_id']; ?>
            </td>
            <td>
                <?php echo $row['guest_name']; ?>
            </td>
            <td>
                <?php echo $row['phone']; ?>
            </td>
            <td>
                <?php echo $row['room_id']; ?>
            </td>
            <td>
                <?php echo $row['check_in']; ?>
            </td>
            <td>
                <?php echo $row['check_out']; ?>
            </td>

        </tr>

        <?php
    }
    ?>

</table>