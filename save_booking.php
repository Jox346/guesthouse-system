<?php

include 'database/connection.php';

// Retrieve the form data from the POST request
$guest_name = $_POST['guest_name'];
$phone = $_POST['phone'];
$room_id = $_POST['room_id'];
$check_in = $_POST['check_in'];
$check_out = $_POST['check_out'];

// Prepare the SQL statement to insert the booking data into the database
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO bookings
    (
        guest_name,
        phone,
        room_id,
        check_in,
        check_out
    )
    VALUES (?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "ssiss",
    $guest_name,
    $phone,
    $room_id,
    $check_in,
    $check_out
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_query(
        $conn,
        "UPDATE rooms
        SET status='Occupied'
        WHERE room_id='$room_id'"
    );

    echo "Booking Saved Successfully!";
}