<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require '../database/connection.php';



?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<div class="row">
    <div class="col-md-2">
        <?php include 'includes/sidebar.php'; ?>
    </div>

    <div class="col-md-10">
        <div class="container mt-4">

            <h2>Add New Room</h2>

            <form action="save_room.php" method="POST">

                <div class="mb-3">
                    <label>Room Number</label>
                    <input type="text" name="room_number" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Room Type</label>

                    <select name="room_type" class="form-control">

                        <option>Single</option>
                        <option>Double</option>
                        <option>Deluxe</option>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Price</label>

                    <input type="number" name="price" class="form-control" required>

                </div>

                <div class="mb-3">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option>Available</option>
                        <option>Occupied</option>

                    </select>

                </div>

                <button class="btn btn-success">

                    Save Room

                </button>

            </form>

        </div>