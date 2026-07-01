<?php

include '../database/connection.php';

$result = mysqli_query(
    $conn,
    "SELECT bookings.booking_id, bookings.guest_name, bookings.phone, bookings.check_in_date, bookings.check_out_date, rooms.room_number FROM bookings JOIN rooms ON bookings.room_id = rooms.room_id ORDER BY bookings.booking_id DESC"

);

?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<div class="row">
    <div class="col-md-2">
        <?php include 'includes/sidebar.php'; ?>
    </div>

    <div class="col-md-10">
        <div class="container mt-4">
            <h1>All Bookings</h1>
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Guest</th>
                        <th>Phone</th>
                        <th>Room</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td>
                                <?= $row['booking_id']; ?>
                            </td>
                            <td>
                                <?= $row['guest_name']; ?>
                            </td>
                            <td>
                                <?= $row['phone']; ?>
                            </td>
                            <td>
                                <?= $row['room_number']; ?>
                            </td>
                            <td>
                                <?= $row['check_in_date']; ?>
                            </td>
                            <td>
                                <?= $row['check_out_date']; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>