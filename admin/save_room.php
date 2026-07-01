<?php

session_start();

require '../database/connection.php';

// Retrieve the form data from the POST request
$room_number = trim($_POST['room_number']);
$room_type = trim($_POST['room_type']);
$price = $_POST['price'];
$status = $_POST['status'];

// Check if the room number already exists in the database
$check = $conn->prepare("SELECT room_id FROM rooms WHERE room_number = ?");

$check->bind_param("s", $room_number);

$check->execute();

$result = $check->get_result();

// Validate the input data
if (empty($room_number)) {
    die("Room number is required.");
}
// Check if the room already exists
if ($result->num_rows > 0) {

    die("Room already exists.");

}

// Prepare and execute the SQL statement to insert the new room into the database
$stmt = $conn->prepare("INSERT INTO rooms (room_number, room_type, price, status) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssds", $room_number, $room_type, $price, $status);
$stmt->execute();

// Check if the insertion was successful
if ($stmt->affected_rows > 0) {
    echo "Room added successfully!";
} else {
    echo "Error adding room: " . $conn->error;
}
header("Location: rooms.php");
exit();

?>