<?php
session_start();
include '../includes/config.php';
if(!isCustomerLoggedIn()) redirect('../login.php');
$cid = $_SESSION['customer_id'];
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) redirect('orders.php');
$oid = (int)$_GET['id'];
$order = mysqli_fetch_assoc(mysqli_query($conn,"SELECT o.*,p.payment_type,p.payment_status,d.delivery_status,d.delivery_date
  FROM ORDER_TABLE o
  LEFT JOIN PAYMENT_TABLE p ON o.order_id=p.order_id
  LEFT JOIN DELIVERY_TABLE d ON o.order_id=d.order_id
  WHERE o.order_id=$oid AND o.c_id=$cid"));
if(!$order) redirect('orders.php');
$items = mysqli_query($conn,"SELECT oi.*,pr.product_name FROM ORDER_ITEM_TABLE oi JOIN PRODUCT_TABLE pr ON oi.product_id=pr.product_id WHERE oi.order_id=$oid");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order #<?php echo $oid; ?> – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f8f9fa;">
<?php include 'dashboard_nav.php'; ?>
<div class="cust-content" style="margin-top:60px;">
  <div class="d-flex align-items-center gap-3 mb-4">
    <a href="orders.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Order #<?php echo $oid; ?></h4>
    <span class="badge <?php echo $order['order_status']=='Delivered'?'bg-success':($order['order_status']=='Pending'?'bg-warning text-dark':'bg-info'); ?> ms-2">
      <?php echo $order['order_status']; ?>
    </span>
  </div>
  <div class="row g-4">
    <div class="col-md-8">
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-3 fw-bold">Order Items</div>
        <div class="card-body p-0">
          <table class="table mb-0">
            <thead class="table-light"><tr><th>Product</th><th>Qty</th><th>Unit Price</th><th>Subtotal</th></tr></thead>
            <tbody>
              <?php while($it = mysqli_fetch_assoc($items)): ?>
              <tr>
                <td><?php echo htmlspecialchars($it['product_name']); ?></td>
                <td><?php echo $it['quantity']; ?></td>
                <td>₹<?php echo number_format($it['price'],2); ?></td>
                <td class="fw-bold">₹<?php echo number_format($it['price']*$it['quantity'],2); ?></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Tracking -->
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-3 fw-bold">Delivery Tracking</div>
        <div class="card-body">
          <?php
          $statuses = ['Processing','Shipped','In Transit','Out for Delivery','Delivered'];
          $curr = array_search($order['delivery_status'], $statuses);
          if($curr === false) $curr = 0;
          ?>
          <div class="d-flex justify-content-between position-relative" style="padding:0 10px;">
            <div style="position:absolute;top:20px;left:5%;right:5%;height:3px;background:#dee2e6;z-index:0;">
              <div style="width:<?php echo ($curr / (count($statuses)-1)) * 100; ?>%;height:100%;background:#1a237e;"></div>
            </div>
            <?php foreach($statuses as $i=>$s): ?>
            <div class="text-center position-relative" style="z-index:1;width:<?php echo 100/count($statuses); ?>%;">
              <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center fw-bold"
                style="width:40px;height:40px;background:<?php echo $i<=$curr?'#1a237e':'#dee2e6'; ?>;color:#fff;font-size:0.85rem;">
                <?php echo $i<$curr ? '✓' : ($i==$curr?'●':($i+1)); ?>
              </div>
              <div class="small mt-1" style="font-size:0.72rem;"><?php echo $s; ?></div>
            </div>
            <?php endforeach; ?>
          </div>
          <?php if($order['delivery_date']): ?>
          <p class="text-muted small mt-3 mb-0"><i class="bi bi-calendar"></i> Delivered on: <?php echo date('d M Y', strtotime($order['delivery_date'])); ?></p>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm p-4 mb-3">
        <h6 class="fw-bold mb-3">Order Summary</h6>
        <div class="d-flex justify-content-between mb-2 text-muted small"><span>Order Date</span><span><?php echo date('d M Y', strtotime($order['order_date'])); ?></span></div>
        <div class="d-flex justify-content-between mb-2 text-muted small"><span>Payment</span><span><?php echo htmlspecialchars($order['payment_type']??'COD'); ?></span></div>
        <div class="d-flex justify-content-between mb-2 text-muted small"><span>Pay Status</span>
          <span class="badge <?php echo $order['payment_status']=='Paid'?'bg-success':'bg-warning text-dark'; ?>"><?php echo htmlspecialchars($order['payment_status']??'Pending'); ?></span>
        </div>
        <hr>
        <div class="d-flex justify-content-between fw-bold"><span>Total</span><span class="text-primary">₹<?php echo number_format($order['total_amount'],2); ?></span></div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
