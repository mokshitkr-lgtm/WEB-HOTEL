<?php
include 'db.php';
include 'header.php';
?>

<div class="card-soft">
  <div class="section-title"><h3>Our Services</h3></div>
  <div class="row">
    <?php
    $res = $mysqli->query("SELECT * FROM hotel_services ORDER BY id");
    if ($res) {
        while ($s = $res->fetch_assoc()) {
            echo '<div class="col-md-6 mb-3">
                    <div class="card-soft">
                      <h5>'.htmlspecialchars($s['title']).'</h5>
                      <p class="text-muted">'.nl2br(htmlspecialchars($s['description'])).'</p>
                    </div>
                  </div>';
        }
    } else {
        echo '<div class="alert alert-danger">Error fetching services: ' . htmlspecialchars($mysqli->error) . '</div>';
    }
    ?>
  </div>
</div>

<?php include 'footer.php'; ?>
