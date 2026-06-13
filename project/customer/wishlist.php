<?php
session_start();
include '../includes/config.php';
if(!isCustomerLoggedIn()) redirect('../login.php');
$cid = $_SESSION['customer_id'];

if(isset($_GET['remove'])) {
    $wid = (int)$_GET['remove'];
    mysqli_query($conn, "DELETE FROM WISHLIST_TABLE WHERE wishlist_id=$wid AND c_id=$cid");
    redirect('wishlist.php');
}

$items = mysqli_query($conn, "SELECT w.*, p.product_name, p.price, p.stock, s.subcategory_name, c.category_name
  FROM WISHLIST_TABLE w
  JOIN PRODUCT_TABLE p ON w.product_id=p.product_id
  JOIN SUBCATEGORY_TABLE s ON p.subcategory_id=s.subcategory_id
  JOIN CATEGORY_TABLE c ON s.category_id=c.category_id
  WHERE w.c_id=$cid ORDER BY w.added_at DESC");
$emojis = ['🏏','👟','⛑️','⚽','🏋️','🦺','👢','🎽'];
$ei = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Wishlist – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f8f9fa;">
<?php include 'dashboard_nav.php'; ?>
<div class="cust-content" style="margin-top:60px;">
  <h4 class="fw-bold mb-4"><i class="bi bi-heart"></i> My Wishlist</h4>
  <?php if(mysqli_num_rows($items)==0): ?>
  <div class="text-center py-5">
    <div class="fs-1">💔</div>
    <h5 class="mt-3">Your wishlist is empty</h5>
    <a href="../products.php" class="btn btn-primary mt-2">Browse Products</a>
  </div>
  <?php else: ?>
  <div class="row g-4">
    <?php while($it = mysqli_fetch_assoc($items)): ?>
    <div class="col-sm-6 col-md-4">
      <div class="card border-0 shadow-sm h-100 product-card">
        <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height:130px;font-size:3rem;">
          <?php echo $emojis[$ei % count($emojis)]; ?>
        </div>
        <div class="card-body d-flex flex-column">
          <span class="badge bg-primary-subtle text-primary mb-2 small"><?php echo htmlspecialchars($it['category_name']); ?></span>
          <h6 class="fw-bold"><?php echo htmlspecialchars($it['product_name']); ?></h6>
          <p class="text-primary fw-bold fs-5 mt-auto mb-2">₹<?php echo number_format($it['price'],2); ?></p>
          <div class="d-flex gap-2">
            <a href="add_to_cart.php?id=<?php echo $it['product_id']; ?>" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-cart-plus"></i> Add to Cart</a>
            <a href="wishlist.php?remove=<?php echo $it['wishlist_id']; ?>" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></a>
          </div>
        </div>
      </div>
    </div>
    <?php $ei++; endwhile; ?>
  </div>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
