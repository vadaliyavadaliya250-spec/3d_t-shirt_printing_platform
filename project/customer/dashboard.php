<?php
session_start();
include '../includes/config.php';
if(!isCustomerLoggedIn()) redirect('../login.php');

$cid = $_SESSION['customer_id'];
$cust = mysqli_fetch_assoc(mysqli_query($conn, "SELECT cu.*, ci.city_name FROM CUSTOMER_TABLE cu LEFT JOIN CITY_TABLE ci ON cu.city_id=ci.city_id WHERE cu.c_id=$cid"));
$orders = mysqli_num_rows(mysqli_query($conn, "SELECT order_id FROM ORDER_TABLE WHERE c_id=$cid"));
$cart   = mysqli_num_rows(mysqli_query($conn, "SELECT ci.cart_item_id FROM CART_ITEM_TABLE ci JOIN CART_TABLE c ON ci.cart_id=c.cart_id WHERE c.c_id=$cid"));
$wish   = mysqli_num_rows(mysqli_query($conn, "SELECT wishlist_id FROM WISHLIST_TABLE WHERE c_id=$cid"));
$recent = mysqli_query($conn, "SELECT * FROM ORDER_TABLE WHERE c_id=$cid ORDER BY order_date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f8f9fa;">
<?php include 'dashboard_nav.php'; ?>

<div class="cust-content" style="margin-top:60px;">
  <h4 class="fw-bold mb-1">Welcome back, <?php echo htmlspecialchars($cust['name']); ?>! 👋</h4>
  <p class="text-muted mb-4">Here is your account overview</p>

  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="stat-card p-4">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon bg-primary-subtle"><i class="bi bi-bag fs-4 text-primary"></i></div>
          <div><div class="fw-bold fs-3"><?php echo $orders; ?></div><div class="text-muted small">Total Orders</div></div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card p-4">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#fff9e6;"><i class="bi bi-cart3 fs-4 text-warning"></i></div>
          <div><div class="fw-bold fs-3"><?php echo $cart; ?></div><div class="text-muted small">Items in Cart</div></div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card p-4">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#fce4ec;"><i class="bi bi-heart fs-4 text-danger"></i></div>
          <div><div class="fw-bold fs-3"><?php echo $wish; ?></div><div class="text-muted small">Wishlist Items</div></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="row g-3 mb-4">
    <div class="col-12"><h6 class="fw-bold">Quick Actions</h6></div>
    <div class="col-6 col-md-3">
      <a href="../products.php" class="btn btn-outline-primary w-100 py-3">
        <i class="bi bi-shop fs-4 d-block mb-1"></i>Shop Now
      </a>
    </div>
    <div class="col-6 col-md-3">
      <a href="cart.php" class="btn btn-outline-warning w-100 py-3">
        <i class="bi bi-cart3 fs-4 d-block mb-1"></i>View Cart
      </a>
    </div>
    <div class="col-6 col-md-3">
      <a href="../tshirt_printing.php" class="btn btn-outline-success w-100 py-3">
        <i class="bi bi-tshirt fs-4 d-block mb-1"></i>Custom Print
      </a>
    </div>
    <div class="col-6 col-md-3">
      <a href="complaints.php" class="btn btn-outline-danger w-100 py-3">
        <i class="bi bi-chat-dots fs-4 d-block mb-1"></i>Complaint
      </a>
    </div>
  </div>

  <!-- Recent Orders -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
      <h6 class="fw-bold mb-0">Recent Orders</h6>
      <a href="orders.php" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead class="table-light">
          <tr><th>Order ID</th><th>Date</th><th>Amount</th><th>Type</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php while($o = mysqli_fetch_assoc($recent)): ?>
          <tr>
            <td><strong>#<?php echo $o['order_id']; ?></strong></td>
            <td><?php echo date('d M Y', strtotime($o['order_date'])); ?></td>
            <td>₹<?php echo number_format($o['total_amount'],2); ?></td>
            <td><span class="badge <?php echo $o['order_type']=='COD'?'bg-info text-dark':'bg-primary'; ?>"><?php echo $o['order_type']; ?></span></td>
            <td>
              <span class="badge <?php echo $o['order_status']=='Delivered'?'bg-success':($o['order_status']=='Pending'?'bg-warning text-dark':'bg-info'); ?>">
                <?php echo $o['order_status']; ?>
              </span>
            </td>
            <td><a href="order_detail.php?id=<?php echo $o['order_id']; ?>" class="btn btn-sm btn-outline-primary">View</a></td>
          </tr>
          <?php endwhile; ?>
          <?php if($orders==0): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">No orders yet. <a href="../products.php">Start shopping →</a></td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
