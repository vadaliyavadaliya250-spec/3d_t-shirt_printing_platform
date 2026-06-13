<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');
if(!isset($_GET['id'])) redirect('orders.php');
$oid = (int)$_GET['id'];
$order = mysqli_fetch_assoc(mysqli_query($conn,"SELECT o.*,cu.name,cu.email,cu.mobile_no,ci.city_name,p.payment_type,p.payment_status,d.delivery_status,d.delivery_date
  FROM ORDER_TABLE o
  JOIN CUSTOMER_TABLE cu ON o.c_id=cu.c_id
  LEFT JOIN CITY_TABLE ci ON cu.city_id=ci.city_id
  LEFT JOIN PAYMENT_TABLE p ON o.order_id=p.order_id
  LEFT JOIN DELIVERY_TABLE d ON o.order_id=d.order_id
  WHERE o.order_id=$oid"));
if(!$order) redirect('orders.php');
$items = mysqli_query($conn,"SELECT oi.*,pr.product_name FROM ORDER_ITEM_TABLE oi JOIN PRODUCT_TABLE pr ON oi.product_id=pr.product_id WHERE oi.order_id=$oid");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>Order #<?php echo $oid; ?> – Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>
<div class="admin-content" style="margin-top:60px;">
  <div class="d-flex align-items-center gap-3 mb-4">
    <a href="orders.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Order #<?php echo $oid; ?></h4>
    <span class="badge <?php echo $order['order_status']=='Delivered'?'bg-success':($order['order_status']=='Pending'?'bg-warning text-dark':'bg-info'); ?>">
      <?php echo $order['order_status']; ?>
    </span>
  </div>
  <div class="row g-4">
    <div class="col-md-8">
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-3 fw-bold">Order Items</div>
        <div class="card-body p-0">
          <table class="table mb-0">
            <thead class="table-light"><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
            <tbody>
              <?php while($it = mysqli_fetch_assoc($items)): ?>
              <tr>
                <td><?php echo htmlspecialchars($it['product_name']); ?></td>
                <td><?php echo $it['quantity']; ?></td>
                <td>₹<?php echo number_format($it['price'],2); ?></td>
                <td class="fw-bold">₹<?php echo number_format($it['price']*$it['quantity'],2); ?></td>
              </tr>
              <?php endwhile; ?>
              <tr class="table-light">
                <td colspan="3" class="text-end fw-bold">Total</td>
                <td class="fw-bold text-primary">₹<?php echo number_format($order['total_amount'],2); ?></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm p-4 mb-3">
        <h6 class="fw-bold mb-3">Customer Details</h6>
        <p class="mb-1"><strong><?php echo htmlspecialchars($order['name']); ?></strong></p>
        <p class="small text-muted mb-1"><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($order['email']); ?></p>
        <p class="small text-muted mb-1"><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($order['mobile_no']); ?></p>
        <p class="small text-muted mb-0"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($order['city_name']??'N/A'); ?></p>
      </div>
      <div class="card border-0 shadow-sm p-4">
        <h6 class="fw-bold mb-3">Payment & Delivery</h6>
        <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Payment Method</span><span><?php echo htmlspecialchars($order['payment_type']??'COD'); ?></span></div>
        <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Payment Status</span>
          <span class="badge <?php echo ($order['payment_status']??'')==='Paid'?'bg-success':'bg-warning text-dark'; ?>"><?php echo htmlspecialchars($order['payment_status']??'Pending'); ?></span>
        </div>
        <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Delivery Status</span>
          <span><?php echo htmlspecialchars($order['delivery_status']??'Processing'); ?></span>
        </div>
        <?php if($order['delivery_date']): ?>
        <div class="d-flex justify-content-between small"><span class="text-muted">Delivered On</span><span><?php echo date('d M Y',strtotime($order['delivery_date'])); ?></span></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
