<!-- File: booking_receipt.php -->

<?php
include 'db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "Invalid Booking ID.";
    exit;
}

$stmt = $mysqli->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    echo "Booking record not found.";
    exit;
}

$name = htmlspecialchars($row['name']);
$age = htmlspecialchars($row['age']);
$gender = htmlspecialchars($row['gender']);
$phone = htmlspecialchars($row['phone']);
$email = htmlspecialchars($row['email']);
$room_type = htmlspecialchars($row['room_type']);
$checkin = $row['checkin'];
$checkout = $row['checkout'];
$notes = nl2br(htmlspecialchars($row['notes']));
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Booking Receipt - #<?php echo $id; ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: Arial, sans-serif; padding:20px; background:#f6f8fb; }
    .receipt { background:#fff; padding:18px; border-radius:8px; max-width:720px; margin:20px auto; box-shadow:0 10px 30px rgba(20,30,40,0.06); }
    .brand { background:#4e73df; color:#fff; padding:10px 14px; border-radius:6px; display:inline-block; font-weight:700; }
    .receipt h2 { margin-top:0; }
    .row-info { margin-top:12px; }
    .meta { color:#666; font-size:0.9rem; }
    .btns { margin-top:14px; display:flex; gap:10px; }
    @media print { .btns { display:none; } body { background: #fff; } }
  </style>
</head>
<body>
  <div class="receipt" id="receiptContent">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <div class="brand">Web Hotel</div>
        <div class="meta">Booking Slip</div>
      </div>
      <div class="text-end">
        <small class="meta">Booking ID: <strong>#<?php echo $id; ?></strong></small><br>
        <small class="meta">Date: <?php echo $checkin; ?></small>
      </div>
    </div>

    <h2 class="mt-3"><?php echo $name; ?></h2>
    <div class="row row-info">
      <div class="col-6"><strong>Age:</strong> <?php echo $age; ?></div>
      <div class="col-6"><strong>Gender:</strong> <?php echo $gender; ?></div>
    </div>
    <div class="row row-info">
      <div class="col-6"><strong>Phone:</strong> <?php echo $phone; ?></div>
      <div class="col-6"><strong>Email:</strong> <?php echo $email; ?></div>
    </div>
    <div class="row row-info">
      <div class="col-6"><strong>Room Type:</strong> <?php echo $room_type; ?></div>
      <div class="col-6"><strong>Check-out:</strong> <?php echo $checkout; ?></div>
    </div>

    <div class="row row-info">
      <div class="col-12"><strong>Notes / Requests:</strong><div style="margin-top:6px;"><?php echo $notes; ?></div></div>
    </div>

    <div class="btns">
      <button class="btn btn-primary" onclick="window.print();">Print</button>
      <button class="btn btn-outline-primary" id="downloadPdf">Download PDF</button>
      <a class="btn btn-sm btn-light" href="booking.php">Close</a>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
  <script>
    document.getElementById('downloadPdf')?.addEventListener('click', function(){
      const element = document.getElementById('receiptContent');
      const opt = {
        margin:       10,
        filename:     'Booking_receipt_<?php echo $id; ?>.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true },
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
      };
      html2pdf().set(opt).from(element).save();
    });
  </script>
</body>
</html>
