<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Include the database connection
require '../database/connection.php';

$totalRooms = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM rooms")
)['total'];

$availableRooms = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM rooms WHERE status='Available'")
)['total'];

$occupiedRooms = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM rooms WHERE status='Occupied'")
)['total'];

$totalBookings = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings")
)['total'];

$revenue = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(price) AS total FROM rooms")
)['total'];

?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<div class="row">
    <div class="col-md-2">
        <?php include 'includes/sidebar.php'; ?>
    </div>

    <div class="col-md-9">

        <h2 class="mt-4">
            Dashboard
        </h2>

        <p>
            Welcome,
            <strong>
                <?php
                $sql = "SELECT username FROM admins WHERE admin_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $_SESSION['admin_id']);
                $stmt->execute();
                $result = $stmt->get_result();
                $row = $result->fetch_assoc();
                echo $row['username']; ?>
            </strong>
        </p>

        <div class="row g-4">

            <div class="col-md-2">

                <div class="card shadow">

                    <div class="card-body text-center">

                        <h5>Rooms</h5>

                        <?php $sql = "SELECT COUNT(*) AS total_rooms FROM rooms";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        $total_rooms = $row['total_rooms'];
                        ?>
                        <h2>
                            <?php echo $total_rooms; ?>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-2">

                <div class="card shadow">

                    <div class="card-body text-center">

                        <h5>Available Rooms</h5>

                        <?php $sql = "SELECT COUNT(*) AS available_rooms FROM rooms WHERE status='Available'";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        $available_rooms = $row['available_rooms'];
                        ?>
                        <h2>
                            <?php echo $available_rooms; ?>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-2">

                <div class="card shadow">

                    <div class="card-body text-center">

                        <h5>Occupied Rooms</h5>

                        <?php $sql = "SELECT COUNT(*) AS occupied_rooms FROM rooms WHERE status='Occupied'";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        $occupied_rooms = $row['occupied_rooms'];
                        ?>
                        <h2>
                            <?php echo $occupied_rooms; ?>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-2">
                <div class="card shadow">

                    <div class="card-body text-center">

                        <h5>Bookings</h5>

                        <?php $sql = "SELECT COUNT(*) AS total_bookings FROM bookings";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        $total_bookings = $row['total_bookings'];
                        ?>
                        <h2>
                            <?php echo $total_bookings; ?>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-2">

                <div class="card shadow">

                    <div class="card-body text-center">

                        <h5>Revenue</h5>

                        <?php $sql = "SELECT SUM(price) AS total_revenue FROM rooms";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        $total_revenue = $row['total_revenue'];
                        ?>
                        <h2>
                            <?php echo "TZS " . $total_revenue; ?>
                        </h2>
                    </div>
                </div>

            </div>
        </div>

        <div class="col-md-10 mt-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Recent Bookings</h5>
                    <?php
                    $recentBookings = mysqli_query(
                        $conn,
                        "SELECT bookings.booking_id, bookings.guest_name, rooms.room_number,rooms.price, bookings.check_in_date,bookings.check_out_date,bookings.phone FROM bookings JOIN rooms ON bookings.room_id = rooms.room_id ORDER BY bookings.booking_id DESC LIMIT 5"
                    );

                    if (mysqli_num_rows($recentBookings) > 0) {
                        echo '<div class="table-responsive">';
                        echo '<table class="table table-bordered table-striped">';
                        echo '<thead><tr><th>Room Number</th><th>Guest Name</th><th>Price</th><th>Check-in Date</th><th>Check-out Date</th><th>Phone</th></tr></thead>';
                        echo '<tbody>';
                        while ($booking = mysqli_fetch_assoc($recentBookings)) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($booking['guest_name']) . '</td>';
                            echo '<td>' . htmlspecialchars($booking['room_number']) . '</td>';
                            echo '<td>' . htmlspecialchars($booking['price']) . '</td>';
                            echo '<td>' . htmlspecialchars($booking['check_in_date']) . '</td>';
                            echo '<td>' . htmlspecialchars($booking['check_out_date']) . '</td>';
                            echo '<td>' . htmlspecialchars($booking['phone']) . '</td>';
                            echo '</tr>';
                        }
                        echo '</tbody></table>';
                        echo '</div>';
                    } else {
                        echo '<p>No recent bookings.</p>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

</div>
</div>

<?php include '../includes/footer.php'; ?>