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

    <div class="col-md-9">
        <div class="container mt-4">
            <h2 class="mt-4 mb-4">Room Management</h2>

            <a href="add_room.php" class="mt-2 mb-4 btn btn-primary">
                + Add Room
            </a>

            <?php $query = mysqli_query($conn, "SELECT * FROM rooms ORDER BY room_id DESC"); ?>

            <table class="table table-bordered table-hover">

                <thead>

                    <tr>

                        <th>Room No</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    <?php while ($room = mysqli_fetch_assoc($query)) { ?>

                        <tr>

                            <td>
                                <?= $room['room_number']; ?>
                            </td>

                            <td>
                                <?= $room['room_type']; ?>
                            </td>

                            <td>
                                TZS <?= number_format($room['price']) ?>
                            </td>

                            <td class="text-center">

                                <?php if ($room['status'] == "Available") { ?>

                                    <span class="badge bg-success">

                                        Available

                                    </span>

                                <?php } else { ?>

                                    <span class="badge bg-danger">

                                        Occupied

                                    </span>

                                <?php } ?>
                            </td>

                            <td>
                                <a href="edit_room.php?id=<?= $room['room_id']; ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <a href="delete_room.php?id=<?= $room['room_id']; ?>" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash3"></i> Delete
                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>
</div>