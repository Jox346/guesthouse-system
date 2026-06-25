<?php
include 'includes/header.php';
include 'database/connect.php';

$rooms = mysqli_query(
    $conn,
    "SELECT * FROM rooms WHERE status='Available'"
);

?>

<div style="padding:40px;">

    <h2>Book a Room</h2>

    <form action="save_booking.php" method="POST">

        <label>Guest Name</label><br>
        <input type="text" name="guest_name" required><br><br>

        <label>Phone Number</label><br>
        <input type="text" name="phone" required><br><br>

        <label>Room</label><br>
        <select name="room_id" required>

            <?php
            while ($room = mysqli_fetch_assoc($rooms)) {
                ?>

                <option value="<?php echo $room['room_id']; ?>">

                    Room
                    <?php echo $room['room_number']; ?>
                    -
                    <?php echo $room['room_type']; ?>

                </option>

                <?php
            }
            ?>

        </select>

        <br><br>

        <label>Check In</label><br>
        <input type="date" name="check_in" required><br><br>

        <label>Check Out</label><br>
        <input type="date" name="check_out" required><br><br>

        <button type="submit">
            Book Room
        </button>

    </form>

</div>

<?php include 'includes/footer.php'; ?>