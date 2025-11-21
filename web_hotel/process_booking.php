<?php
// process_booking.php
include 'db.php';

// Get form data safely
$guest_name = $_POST['guest_name'] ?? '';
$age = $_POST['age'] ?? null;
$gender = $_POST['gender'] ?? 'Male';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$room_type = $_POST['room_type'] ?? '';
$check_in = $_POST['check_in'] ?? null;
$check_out = $_POST['check_out'] ?? null;
$special_requests = $_POST['special_requests'] ?? '';

// Simple validation
if(!$guest_name || !$phone || !$room_type || !$check_in || !$check_out){
    die("Please fill all required fields.");
}

// Insert booking
$stmt = $mysqli->prepare("INSERT INTO bookings (guest_name, age, gender, phone, email, room_type, check_in, check_out, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sisssssss", $guest_name, $age, $gender, $phone, $email, $room_type, $check_in, $check_out, $special_requests);

if($stmt->execute()){
    echo "<div class='alert alert-success'>Room booked successfully!</div>";
    echo "<a href='booking.php'>Book Another Room</a>";
} else {
    echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
}

$stmt->close();
$mysqli->close();
?>
