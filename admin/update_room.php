<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require '../database/connection.php';

// Get the form data
$id = $_POST['room_id'];
$room_number = $_POST['room_number'];
$room_type = $_POST['room_type'];
$price = $_POST['price'];
$status = $_POST['status'];

if (empty($room_number) || empty($room_type) || empty($price) || empty($status)) {
    echo "All fields are required.";
    exit();
}

// Check if the room number already exists for a different room
$check = $conn->prepare("SELECT * FROM rooms WHERE room_number = ? AND room_id != ?");
$check->bind_param("si", $room_number, $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "Room number already exists.";
    exit();
}

$stmt = $conn->prepare("UPDATE rooms SET room_number = ?, room_type = ?, price = ?, status = ? WHERE room_id = ?");

$stmt->bind_param("ssdsi", $room_number, $room_type, $price, $status, $id);

if ($stmt->execute()) {
    header("Location: rooms.php");
    exit();
} else {
    echo "Error updating room.";
}

$stmt->close();
$conn->close();

?>