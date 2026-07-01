<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require '../database/connection.php';

?>

<?php

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM rooms WHERE room_id = ?");

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$room = $result->fetch_assoc();

?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<div class="row">
    <div class="col-md-2">
        <?php include 'includes/sidebar.php'; ?>
    </div>

    <div class="col-md-10">
        <div class="container mt-4">

            <h2>Edit Room</h2>

            <form action="update_room.php" method="POST">

                <input type="hidden" name="room_id" value="<?= $room['room_id']; ?>">

                <div class="mb-3">
                    <label>Room Number</label>
                    <input type="text" name="room_number" class="form-control" value="<?= $room['room_number']; ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label>Room Type</label>

                    <select name="room_type" class="form-control">

                        <option <?= $room['room_type'] == 'Single' ? 'selected' : ''; ?>>Single</option>
                        <option <?= $room['room_type'] == 'Double' ? 'selected' : ''; ?>>Double</option>
                        <option <?= $room['room_type'] == 'Deluxe' ? 'selected' : ''; ?>>Deluxe</option>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Price</label>

                    <input type="number" name="price" class="form-control" value="<?= $room['price']; ?>" required>

                </div>

                <div class="mb-3">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option <?= $room['status'] == 'Available' ? 'selected' : ''; ?>>Available</option>
                        <option <?= $room['status'] == 'Occupied' ? 'selected' : ''; ?>>Occupied</option>

                    </select>

                </div>

                <button class="btn btn-success">

                    Update Room

                </button>

            </form>