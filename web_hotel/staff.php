<?php
// staff.php
include 'db.php';
include 'header.php';
?>

<div class="card-soft">
  <div class="section-title"><h3>Our Staff</h3></div>
  <div class="row g-3">
    <?php
    // Correct table name and check query success
    $res = $mysqli->query("SELECT * FROM staff ORDER BY name");

    if($res){
        while($staff = $res->fetch_assoc()){
            echo '<div class="col-md-4">
                    <div class="card-soft">
                      <h5>'.htmlspecialchars($staff['name']).'</h5>
                      <small class="text-muted">'.htmlspecialchars($staff['role']).'</small>
                      <p class="text-muted">'.nl2br(htmlspecialchars($staff['bio'])).'</p>
                      <div><i class="bi bi-telephone"></i> '.htmlspecialchars($staff['phone']).'
                      <span class="ms-2"><i class="bi bi-envelope"></i> '.htmlspecialchars($staff['email']).'</span></div>
                    </div>
                  </div>';
        }
    } else {
        echo '<div class="alert alert-danger">Error fetching staff: ' . htmlspecialchars($mysqli->error) . '</div>';
    }
    ?>
  </div>
</div>

<?php include 'footer.php'; ?>
