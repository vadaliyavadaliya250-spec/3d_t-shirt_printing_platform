<?php
session_start();
include '../includes/config.php';
if(!isset($_SESSION['emp_id'])) redirect('login.php');

$prods = mysqli_query($conn,"SELECT p.*,s.subcategory_name,c.category_name FROM PRODUCT_TABLE p
  JOIN SUBCATEGORY_TABLE s ON p.subcategory_id=s.subcategory_id
  JOIN CATEGORY_TABLE c ON s.category_id=c.category_id
  ORDER BY c.category_name, p.product_name");
$emojis = ['🏏','👟','⛑️','⚽','🏋️','🦺','👢','🎽','🏐','⚾'];
$ei=0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>Products – Employee</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'emp_nav.php'; ?>
<div style="margin-left:230px;padding:25px;margin-top:60px;">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-box"></i> Available Products</h4>
    <a href="place_order.php" class="btn text-white fw-bold" style="background:#00695c;"><i class="bi bi-bag-plus"></i> Place COD Order</a>
  </div>
  <div class="row g-3">
    <?php while($p = mysqli_fetch_assoc($prods)): ?>
    <div class="col-md-4 col-lg-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height:100px;font-size:2.5rem;">
          <?php echo $emojis[$ei % count($emojis)]; ?>
        </div>
        <div class="card-body py-2 px-3">
          <div class="small text-muted"><?php echo htmlspecialchars($p['category_name']); ?></div>
          <div class="fw-bold small"><?php echo htmlspecialchars($p['product_name']); ?></div>
          <div class="text-primary fw-bold">₹<?php echo number_format($p['price'],2); ?></div>
          <span class="badge <?php echo $p['stock']<10?'bg-danger':($p['stock']<30?'bg-warning text-dark':'bg-success'); ?> small">
            Stock: <?php echo $p['stock']; ?>
          </span>
        </div>
      </div>
    </div>
    <?php $ei++; endwhile; ?>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
