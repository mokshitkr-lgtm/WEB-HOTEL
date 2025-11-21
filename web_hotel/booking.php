<?php
// booking.php
include 'db.php';
include 'header.php';

$success = false;
$error = '';
$guest_name = $age = $gender = $phone = $email = $room_type = $check_in = $check_out = $special_requests = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $guest_name = trim($_POST['guest_name']);
    $age = intval($_POST['age']);
    $gender = $_POST['gender'];
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $room_type = $_POST['room_type'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $special_requests = trim($_POST['special_requests']);

    if (empty($guest_name) || empty($phone) || empty($room_type) || empty($check_in) || empty($check_out)) {
        $error = "Please fill in all required fields.";
    } else {
        $stmt = $mysqli->prepare("INSERT INTO bookings (guest_name, age, gender, phone, email, room_type, check_in, check_out, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sisssssss", $guest_name, $age, $gender, $phone, $email, $room_type, $check_in, $check_out, $special_requests);

        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = "Error booking room: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Fetch room types from rooms table
$room_result = $mysqli->query("SELECT DISTINCT room_type FROM rooms WHERE status='Available' ORDER BY room_type");
$room_types = [];
if ($room_result) {
    while ($row = $room_result->fetch_assoc()) {
        $room_types[] = $row['room_type'];
    }
}
?>

<div class="container mt-5">
    <div class="card-soft p-4 shadow">
        <?php if ($success): ?>
            <div class="alert alert-success text-center p-4 shadow rounded" role="alert">
                <h4 class="alert-heading">🎉 Room Booked Successfully!</h4>
                <p>Your room reservation has been recorded. We look forward to welcoming you!</p>
                <hr>
                <a href="booking.php" class="btn btn-primary btn-lg">Book Another Room</a>
                <a href="index.php" class="btn btn-outline-secondary btn-lg">Go to Home</a>
            </div>
        <?php else: ?>
            <h2 class="mb-4 text-center">Room Booking</h2>
            <?php if($error) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
            <form method="POST" action="">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="guest_name" class="form-control" value="<?php echo htmlspecialchars($guest_name); ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Age</label>
                        <input type="number" name="age" class="form-control" value="<?php echo htmlspecialchars($age); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-control">
                            <option value="Male" <?php if($gender=='Male') echo 'selected'; ?>>Male</option>
                            <option value="Female" <?php if($gender=='Female') echo 'selected'; ?>>Female</option>
                            <option value="Other" <?php if($gender=='Other') echo 'selected'; ?>>Other</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Phone *</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($phone); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Room Type *</label>
                        <select name="room_type" class="form-control" required>
                            <option value="">Select Room Type</option>
                            <?php foreach($room_types as $type): ?>
                                <option value="<?php echo htmlspecialchars($type); ?>" <?php if($room_type==$type) echo 'selected'; ?>><?php echo htmlspecialchars($type); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Check-in *</label>
                        <input type="date" name="check_in" class="form-control" value="<?php echo htmlspecialchars($check_in); ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Check-out *</label>
                        <input type="date" name="check_out" class="form-control" value="<?php echo htmlspecialchars($check_out); ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Special Requests</label>
                    <textarea name="special_requests" class="form-control"><?php echo htmlspecialchars($special_requests); ?></textarea>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-lg">Book Room</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
