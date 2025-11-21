<?php include 'db.php'; include 'header.php'; ?>

<div class="hero card-soft mb-4">
  <div class="row align-items-center">
    <div class="col-md-7">
      <h1 class="mb-2">Welcome to <span class="text-primary">Web Hotel</span></h1>
      <p class="text-muted">Comfortable rooms, excellent services, and customer-friendly staff. Book your stay or explore our services below.</p>
      <a href="booking.php" class="btn btn-primary btn-lg"><i class="bi bi-card-checklist me-2"></i>Book a Room</a>
    </div>
    <div class="col-md-5 text-center">
      <img src="https://via.placeholder.com/360x220?text=Web+Hotel" class="img-fluid rounded" alt="Web Hotel">
    </div>
  </div>
</div>

<h1 class="main-title">Enjoy a Comfortable & Relaxing Stay</h1>

<h2 class="section-title">Our Hotel Services</h2>
<div class="services">

<?php
$res = $mysqli->query("SELECT id, title, description FROM hotel_services ORDER BY id");
while($s = $res->fetch_assoc()){
  echo '<div class="card-soft" style="width:300px">
          <img src="https://via.placeholder.com/300x140?text='.rawurlencode($s['title']).'" class="img-fluid rounded">
          <div style="padding:10px">
            <h5>'.htmlspecialchars($s['title']).'</h5>
            <div class="text-muted">'.htmlspecialchars($s['description']).'</div>
          </div>
        </div>';
}
?>

</div>

<?php include 'footer.php'; ?>
