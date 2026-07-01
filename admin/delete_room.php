<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require '../database/connection.php';

// Get the room ID from the query parameter
$id = $_GET['id'];

// Prepare and execute the SQL statement to fetch the room details
$stmt = $conn->prepare("SELECT * FROM rooms WHERE room_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

// Get the result and fetch the room details
$result = $stmt->get_result();

$room = $result->fetch_assoc();
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<div class="container mt-5">

    <h3 class="text-danger">

        Delete Room

    </h3>

    <p>

        Are you sure you want to delete

        <strong>

            Room <?= $room['room_number']; ?>

        </strong>?

    </p>

    <a href="rooms.php" class="btn btn-secondary">

        Cancel

    </a>

    <form action="destroy_room.php" method="POST" style="display:inline;">

        <input type="hidden" name="room_id" value="<?= $room['room_id']; ?>">

        <button class="btn btn-danger">

            Delete

        </button>

    </form>

</div>