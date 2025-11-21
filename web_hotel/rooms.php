<?php
// rooms.php
// File: C:\xampp\htdocs\udaymp\web_hotel\rooms.php

include 'db.php';
include 'header.php';
?>

<div class="card-soft">
    <div class="section-title"><h3>Available Rooms</h3></div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Room Number</th>
                    <th>Room Type</th>
                    <th>Guest Name</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                </tr>
            </thead>
            <tbody>
            <?php
            // Fetch all bookings
            $res = $mysqli->query("SELECT * FROM bookings ORDER BY check_in ASC");

            if ($res && $res->num_rows > 0) {
                while ($row = $res->fetch_assoc()) {
                    echo '<tr>
                        <td>'.htmlspecialchars($row['room_number']).'</td>
                        <td>'.htmlspecialchars($row['room_type']).'</td>
                        <td>'.htmlspecialchars($row['guest_name']).'</td>
                        <td>'.htmlspecialchars($row['check_in']).'</td>
                        <td>'.htmlspecialchars($row['check_out']).'</td>
                    </tr>';
                }
            } else {
                echo '<tr><td colspan="5" class="text-center">No rooms booked yet.</td></tr>';
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
