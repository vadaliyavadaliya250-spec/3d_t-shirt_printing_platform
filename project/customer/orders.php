<?php
session_start();
include '../includes/config.php';
if(!isCustomerLoggedIn()) redirect('../login.php');
$cid = $_SESSION['customer_id'];
$orders = mysqli_query($conn, "SELECT o.*, p.payment_type, p.payment_status, d.delivery_status
  FROM ORDER_TABLE o
  LEFT JOIN PAYMENT_TABLE p ON o.order_id=p.order_id
  LEFT JOIN DELIVERY_TABLE d ON o.order_id=d.order_id
  WHERE o.c_id=$cid ORDER BY o.order_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Orders – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f8f9fa;">
<?php include 'dashboard_nav.php'; ?>
<div class="cust-content" style="margin-top:60px;">
  <h4 class="fw-bold mb-4"><i class="bi bi-bag"></i> My Orders</h4>
  <?php if(isset($_GET['success'])): ?>
  <div class="alert alert-success"><i class="bi bi-check-circle"></i> Order placed successfully! We will process it shortly.</div>
  <?php endif; ?>
  <?php if(mysqli_num_rows($orders)==0): ?>
  <div class="text-center py-5">
    <div class="fs-1">📦</div>
    <h5 class="mt-3">No orders yet</h5>
    <a href="../products.php" class="btn btn-primary mt-2">Shop Now</a>
  </div>
  <?php else: ?>
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead class="table-light">
          <tr><th>Order ID</th><th>Date</th><th>Total</th><th>Payment</th><th>Order Status</th><th>Delivery</th><th>Details</th></tr>
        </thead>
        <tbody>
          <?php while($o = mysqli_fetch_assoc($orders)): ?>
          <tr>
            <td><strong>#<?php echo $o['order_id']; ?></strong></td>
            <td><?php echo date('d M Y', strtotime($o['order_date'])); ?></td>
            <td class="fw-bold">₹<?php echo number_format($o['total_amount'],2); ?></td>
            <td>
              <span class="badge <?php echo $o['payment_status']=='Paid'?'bg-success':'bg-warning text-dark'; ?>">
                <?php echo htmlspecialchars($o['payment_type']??'COD'); ?> – <?php echo htmlspecialchars($o['payment_status']??'Pending'); ?>
              </span>
            </td>
            <td>
              <span class="badge <?php echo $o['order_status']=='Delivered'?'bg-success':($o['order_status']=='Pending'?'bg-warning text-dark':'bg-info'); ?>">
                <?php echo htmlspecialchars($o['order_status']); ?>
              </span>
            </td>
            <td>
              <span class="badge bg-secondary"><?php echo htmlspecialchars($o['delivery_status']??'Processing'); ?></span>
            </td>
            <td><a href="order_detail.php?id=<?php echo $o['order_id']; ?>" class="btn btn-sm btn-outline-primary">View</a></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
