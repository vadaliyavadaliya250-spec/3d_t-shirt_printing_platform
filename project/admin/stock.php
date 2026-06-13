<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');

$success = '';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_stock'])) {
    $pid   = (int)$_POST['product_id'];
    $stock = (int)$_POST['new_stock'];
    mysqli_query($conn,"UPDATE PRODUCT_TABLE SET stock=$stock WHERE product_id=$pid");
    $success = 'Stock updated!';
}

$filter = '';
if(isset($_GET['filter'])) {
    if($_GET['filter']=='low') $filter = "WHERE p.stock > 0 AND p.stock < 10";
    elseif($_GET['filter']=='out') $filter = "WHERE p.stock = 0";
}

$prods = mysqli_query($conn,"SELECT p.*,s.subcategory_name,c.category_name FROM PRODUCT_TABLE p
  JOIN SUBCATEGORY_TABLE s ON p.subcategory_id=s.subcategory_id
  JOIN CATEGORY_TABLE c ON s.category_id=c.category_id
  $filter ORDER BY p.stock ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>Stock Management – Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>
<div class="admin-content" style="margin-top:60px;">
  <h4 class="fw-bold mb-4">Stock Management</h4>
  <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>

  <div class="d-flex gap-2 mb-4">
    <a href="stock.php" class="btn btn-sm <?php echo !isset($_GET['filter'])?'btn-primary':'btn-outline-secondary'; ?>">All Products</a>
    <a href="stock.php?filter=low" class="btn btn-sm <?php echo (isset($_GET['filter'])&&$_GET['filter']=='low')?'btn-warning':'btn-outline-warning'; ?>">Low Stock (&lt;10)</a>
    <a href="stock.php?filter=out" class="btn btn-sm <?php echo (isset($_GET['filter'])&&$_GET['filter']=='out')?'btn-danger':'btn-outline-danger'; ?>">Out of Stock</a>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <table class="table mb-0 align-middle">
        <thead class="table-light">
          <tr><th>Product</th><th>Category</th><th>Current Stock</th><th>Status</th><th>Update Stock</th></tr>
        </thead>
        <tbody>
          <?php while($p = mysqli_fetch_assoc($prods)): ?>
          <tr>
            <td><strong><?php echo htmlspecialchars($p['product_name']); ?></strong></td>
            <td><small class="text-muted"><?php echo htmlspecialchars($p['category_name']); ?></small></td>
            <td>
              <span class="fw-bold fs-5"><?php echo $p['stock']; ?></span>
              <div class="progress mt-1" style="height:6px;width:100px;">
                <div class="progress-bar <?php echo $p['stock']<10?'bg-danger':($p['stock']<30?'bg-warning':'bg-success'); ?>"
                  style="width:<?php echo min(100, $p['stock']*2); ?>%"></div>
              </div>
            </td>
            <td>
              <?php if($p['stock']==0): ?>
                <span class="badge bg-danger">Out of Stock</span>
              <?php elseif($p['stock']<10): ?>
                <span class="badge bg-warning text-dark">Low Stock</span>
              <?php else: ?>
                <span class="badge bg-success">In Stock</span>
              <?php endif; ?>
            </td>
            <td>
              <form method="POST" class="d-flex gap-2 align-items-center">
                <input type="hidden" name="product_id" value="<?php echo $p['product_id']; ?>">
                <input type="number" name="new_stock" class="form-control form-control-sm" style="width:80px;" value="<?php echo $p['stock']; ?>" min="0">
                <button name="update_stock" class="btn btn-sm btn-outline-primary">Update</button>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
