<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require '../database/connection.php';

// Get the room ID from the form submission
$id = $_POST['room_id'];

$stmt = $conn->prepare("DELETE FROM rooms WHERE room_id=?");

$stmt->bind_param("i", $id);

$stmt->execute();

// Check if the room has existing bookings
$check = $conn->prepare("SELECT * FROM bookings WHERE room_id = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    // Room has existing bookings, cannot delete
    $_SESSION['error'] = "Cannot delete room with existing bookings.";
} else {
    // No existing bookings, proceed with deletion
    $stmt = $conn->prepare("DELETE FROM rooms WHERE room_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: rooms.php");
exit();
