<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');
if(!isset($_GET['order_id'])) redirect('billing.php');
$oid = (int)$_GET['order_id'];
$order = mysqli_fetch_assoc(mysqli_query($conn,"SELECT o.*,cu.name,cu.email,cu.mobile_no,ci.city_name,p.payment_type,p.payment_status,p.payment_date
  FROM ORDER_TABLE o JOIN CUSTOMER_TABLE cu ON o.c_id=cu.c_id
  LEFT JOIN CITY_TABLE ci ON cu.city_id=ci.city_id
  LEFT JOIN PAYMENT_TABLE p ON o.order_id=p.order_id
  WHERE o.order_id=$oid"));
if(!$order) redirect('billing.php');
$items = mysqli_query($conn,"SELECT oi.*,pr.product_name FROM ORDER_ITEM_TABLE oi JOIN PRODUCT_TABLE pr ON oi.product_id=pr.product_id WHERE oi.order_id=$oid");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>Invoice #<?php echo $oid; ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body { background:#fff; font-family:'Segoe UI',sans-serif; }
    .invoice-box { max-width: 750px; margin: 30px auto; padding: 30px; border: 1px solid #eee; }
    @media print { .no-print { display: none; } }
  </style>
</head>
<body>
<div class="invoice-box shadow-sm">
  <!-- Header -->
  <div class="d-flex justify-content-between align-items-start mb-4">
    <div>
      <h3 class="fw-bold mb-1" style="color:#1a237e;">🏏 Dhruvi Sports</h3>
      <p class="text-muted small mb-0">Near Post Office, Lala Complex, Bareja, Ahmedabad</p>
      <p class="text-muted small mb-0">+91 9313497297 | admin@dhruviaports.com</p>
    </div>
    <div class="text-end">
      <h5 class="fw-bold">INVOICE</h5>
      <p class="text-muted small mb-0">Invoice #INV-<?php echo str_pad($oid,5,'0',STR_PAD_LEFT); ?></p>
      <p class="text-muted small mb-0">Date: <?php echo date('d M Y',strtotime($order['order_date'])); ?></p>
      <span class="badge bg-<?php echo $order['payment_status']=='Paid'?'success':'warning text-dark'; ?>"><?php echo $order['payment_status']; ?></span>
    </div>
  </div>
  <hr>
  <!-- Bill To -->
  <div class="row mb-4">
    <div class="col-6">
      <h6 class="fw-bold">Bill To:</h6>
      <p class="mb-0 fw-semibold"><?php echo htmlspecialchars($order['name']); ?></p>
      <p class="text-muted small mb-0"><?php echo htmlspecialchars($order['email']); ?></p>
      <p class="text-muted small mb-0"><?php echo htmlspecialchars($order['mobile_no']); ?></p>
      <p class="text-muted small mb-0"><?php echo htmlspecialchars($order['city_name']??''); ?></p>
    </div>
    <div class="col-6 text-end">
      <h6 class="fw-bold">Payment Method:</h6>
      <p class="mb-0"><?php echo htmlspecialchars($order['payment_type']??'COD'); ?></p>
      <p class="text-muted small mb-0">Order Status: <?php echo htmlspecialchars($order['order_status']); ?></p>
    </div>
  </div>
  <!-- Items -->
  <table class="table">
    <thead style="background:#1a237e;color:#fff;">
      <tr><th>Product</th><th class="text-center">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Total</th></tr>
    </thead>
    <tbody>
      <?php $subtotal=0; while($it = mysqli_fetch_assoc($items)):
      $line = $it['price']*$it['quantity']; $subtotal += $line; ?>
      <tr>
        <td><?php echo htmlspecialchars($it['product_name']); ?></td>
        <td class="text-center"><?php echo $it['quantity']; ?></td>
        <td class="text-end">₹<?php echo number_format($it['price'],2); ?></td>
        <td class="text-end">₹<?php echo number_format($line,2); ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
    <tfoot>
      <tr><td colspan="3" class="text-end fw-semibold">Subtotal</td><td class="text-end">₹<?php echo number_format($subtotal,2); ?></td></tr>
      <tr><td colspan="3" class="text-end fw-semibold">Shipping</td><td class="text-end text-success">Free</td></tr>
      <tr style="background:#e8eaf6;"><td colspan="3" class="text-end fw-bold fs-5">TOTAL</td><td class="text-end fw-bold fs-5" style="color:#1a237e;">₹<?php echo number_format($order['total_amount'],2); ?></td></tr>
    </tfoot>
  </table>
  <p class="text-muted small text-center mt-4">Thank you for shopping at Dhruvi Sports! | Group 33</p>
  <div class="text-center no-print mt-3">
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Print Invoice</button>
    <a href="billing.php" class="btn btn-outline-secondary ms-2">Back</a>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
