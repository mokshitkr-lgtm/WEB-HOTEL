<?php
include 'db.php';
include 'header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $mysqli->real_escape_string($_POST['name']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $subject = $mysqli->real_escape_string($_POST['subject']);
    $message = $mysqli->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
    if ($mysqli->query($sql)) {
        $success = "Message sent successfully!";
    } else {
        $error = "Error: " . $mysqli->error;
    }
}
?>

<div class="card-soft">
  <div class="section-title"><h3>Contact Us</h3></div>

  <?php if($success) echo '<div class="alert alert-success">'.$success.'</div>'; ?>
  <?php if($error) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>

  <form method="post">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Subject</label>
      <input type="text" name="subject" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Message</label>
      <textarea name="message" class="form-control" rows="4" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Send Message</button>
  </form>
</div>

<?php include 'footer.php'; ?>
