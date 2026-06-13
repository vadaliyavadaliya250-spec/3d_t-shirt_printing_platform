<?php
session_start();
include '../includes/config.php';
if(!isset($_SESSION['emp_id'])) redirect('login.php');
$eid = $_SESSION['emp_id'];
if(!isset($_GET['id'])) redirect('my_orders.php');
$oid = (int)$_GET['id'];

// Only allow update if order belongs to this employee
$order = mysqli_fetch_assoc(mysqli_query($conn,"SELECT o.*,cu.name as cname,cu.email,cu.mobile_no,p.payment_type,p.payment_status,d.delivery_status,d.delivery_date
  FROM ORDER_TABLE o
  LEFT JOIN CUSTOMER_TABLE cu ON o.c_id=cu.c_id
  LEFT JOIN PAYMENT_TABLE p ON o.order_id=p.order_id
  LEFT JOIN DELIVERY_TABLE d ON o.order_id=d.order_id
  WHERE o.order_id=$oid"));
if(!$order) redirect('my_orders.php');

$can_edit = ($order['emp_id'] == $eid);

if($_SERVER['REQUEST_METHOD']==='POST' && $can_edit) {
    $status    = sanitize($conn,$_POST['order_status']);
    $del_st    = sanitize($conn,$_POST['delivery_status']);
    $pay_st    = sanitize($conn,$_POST['payment_status']);
    mysqli_query($conn,"UPDATE ORDER_TABLE SET order_status='$status' WHERE order_id=$oid");
    mysqli_query($conn,"UPDATE DELIVERY_TABLE SET delivery_status='$del_st' WHERE order_id=$oid");
    mysqli_query($conn,"UPDATE PAYMENT_TABLE SET payment_status='$pay_st' WHERE order_id=$oid");
    if($del_st=='Delivered') {
        $today = date('Y-m-d');
        mysqli_query($conn,"UPDATE DELIVERY_TABLE SET delivery_date='$today' WHERE order_id=$oid");
        mysqli_query($conn,"UPDATE ORDER_TABLE SET order_status='Delivered' WHERE order_id=$oid");
    }
    redirect("order_detail.php?id=$oid&updated=1");
}

$items = mysqli_query($conn,"SELECT oi.*,pr.product_name FROM ORDER_ITEM_TABLE oi JOIN PRODUCT_TABLE pr ON oi.product_id=pr.product_id WHERE oi.order_id=$oid");
$cname = $order['cname'] ?: ($order['customer_name'] ?: 'Walk-in Customer');
$cmob  = $order['mobile_no'] ?: ($order['customer_mobile'] ?: '—');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>Order #<?php echo $oid; ?> – Employee</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'emp_nav.php'; ?>
<div style="margin-left:230px;padding:25px;margin-top:60px;">
  <div class="d-flex align-items-center gap-3 mb-4">
    <a href="my_orders.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Order #<?php echo $oid; ?></h4>
    <span class="badge <?php echo $order['order_status']=='Delivered'?'bg-success':($order['order_status']=='Pending'?'bg-warning text-dark':'bg-info'); ?>">
      <?php echo $order['order_status']; ?>
    </span>
    <span class="badge bg-info text-dark"><?php echo $order['order_type']; ?></span>
  </div>

  <?php if(isset($_GET['updated'])): ?>
  <div class="alert alert-success"><i class="bi bi-check-circle"></i> Order status updated successfully!</div>
  <?php endif; ?>

  <div class="row g-4">
    <div class="col-md-7">
      <!-- Order Items -->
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
                <td colspan="3" class="text-end fw-bold">COD Total</td>
                <td class="fw-bold text-success fs-5">₹<?php echo number_format($order['total_amount'],2); ?></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Update Status (only if this employee's order) -->
      <?php if($can_edit): ?>
      <div class="card border-0 shadow-sm p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-pencil-square text-success"></i> Update Order Status</h6>
        <form method="POST">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label fw-semibold small">Order Status</label>
              <select name="order_status" class="form-select">
                <?php foreach(['Pending','Confirmed','Shipped','Delivered','Cancelled'] as $s): ?>
                <option <?php echo $order['order_status']==$s?'selected':''; ?>><?php echo $s; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold small">Delivery Status</label>
              <select name="delivery_status" class="form-select">
                <?php foreach(['Processing','Shipped','In Transit','Out for Delivery','Delivered'] as $s): ?>
                <option <?php echo ($order['delivery_status']??'')==$s?'selected':''; ?>><?php echo $s; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold small">Payment Status</label>
              <select name="payment_status" class="form-select">
                <option <?php echo ($order['payment_status']??'')==='Pending'?'selected':''; ?>>Pending</option>
                <option <?php echo ($order['payment_status']??'')==='Paid'?'selected':''; ?>>Paid</option>
              </select>
            </div>
            <div class="col-12">
              <button class="btn fw-bold text-white" style="background:#00695c;">
                <i class="bi bi-save"></i> Update Status
              </button>
            </div>
          </div>
        </form>
      </div>
      <?php endif; ?>
    </div>

    <div class="col-md-5">
      <!-- Customer Info -->
      <div class="card border-0 shadow-sm p-4 mb-3">
        <h6 class="fw-bold mb-3">Customer Details</h6>
        <p class="mb-1"><i class="bi bi-person text-success"></i> <strong><?php echo htmlspecialchars($cname); ?></strong></p>
        <p class="mb-1 small text-muted"><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($cmob); ?></p>
        <?php if($order['customer_address'] ?? $order['shipping_address']): ?>
        <p class="mb-0 small text-muted"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($order['customer_address'] ?? $order['shipping_address']); ?></p>
        <?php endif; ?>
      </div>
      <!-- Payment Summary -->
      <div class="card border-0 shadow-sm p-4">
        <h6 class="fw-bold mb-3">Payment Summary</h6>
        <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Method</span><span class="badge bg-secondary">Cash on Delivery</span></div>
        <div class="d-flex justify-content-between small mb-2">
          <span class="text-muted">Payment Status</span>
          <span class="badge <?php echo ($order['payment_status']??'')==='Paid'?'bg-success':'bg-warning text-dark'; ?>">
            <?php echo htmlspecialchars($order['payment_status']??'Pending'); ?>
          </span>
        </div>
        <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Delivery</span><span><?php echo htmlspecialchars($order['delivery_status']??'Processing'); ?></span></div>
        <hr>
        <div class="d-flex justify-content-between fw-bold"><span>Total to Collect</span><span class="text-success">₹<?php echo number_format($order['total_amount'],2); ?></span></div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
