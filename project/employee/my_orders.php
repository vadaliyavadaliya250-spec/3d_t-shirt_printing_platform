<?php
session_start();
include '../includes/config.php';
if(!isset($_SESSION['emp_id'])) redirect('login.php');
$eid = (int)$_SESSION['emp_id'];

// Filter
$fStatus = $_GET['status'] ?? '';
$where   = "WHERE o.assigned_emp_id = $eid";
if($fStatus) $where .= " AND o.order_status='" . sanitize($conn,$fStatus) . "'";

$orders = mysqli_query($conn,
    "SELECT o.*, cu.name AS cname, cu.mobile_no, cu.email,
            ci.city_name,
            p.payment_type, p.payment_status,
            d.delivery_status
     FROM ORDER_TABLE o
     LEFT JOIN CUSTOMER_TABLE cu ON o.c_id = cu.c_id
     LEFT JOIN CITY_TABLE ci     ON cu.city_id = ci.city_id
     LEFT JOIN PAYMENT_TABLE p   ON o.order_id = p.order_id
     LEFT JOIN DELIVERY_TABLE d  ON o.order_id = d.order_id
     $where
     ORDER BY o.assigned_at DESC");

$statuses = ['Pending','Confirmed','Shipped','Delivered','Cancelled'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>My Orders – Employee | Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .orders-table th { background:#e0f2f1; color:#004d40; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.4px; }
    .orders-table td { font-size:13px; vertical-align:middle; }
    .orders-table tbody tr:hover { background:#f0faf8; }
  </style>
</head>
<body style="background:#f1f3f9;">
<?php include 'emp_nav.php'; ?>

<div style="margin-left:220px;padding:28px 24px;margin-top:60px;">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-1"><i class="bi bi-bag-check me-2"></i>My Orders</h4>
      <small class="text-muted">Orders assigned to you by admin</small>
    </div>
  </div>

  <!-- Status Filter -->
  <div class="d-flex gap-2 mb-4 flex-wrap">
    <a href="my_orders.php" class="btn btn-sm <?php echo !$fStatus?'text-white':'btn-outline-secondary'; ?>"
       style="<?php echo !$fStatus?'background:#00695c;':'' ?>">All</a>
    <?php foreach($statuses as $s):
      $active = $fStatus===$s;
    ?>
    <a href="my_orders.php?status=<?php echo urlencode($s); ?>"
       class="btn btn-sm <?php echo $active?'text-white':'btn-outline-secondary'; ?>"
       style="<?php echo $active?'background:#00695c;':'' ?>">
      <?php echo $s; ?>
    </a>
    <?php endforeach; ?>
  </div>

  <div class="card border-0 shadow-sm" style="border-radius:14px;overflow:hidden;">
    <div class="card-body p-0">
      <table class="table orders-table mb-0">
        <thead>
          <tr>
            <th class="ps-3">Order ID</th>
            <th>Customer</th>
            <th>City</th>
            <th>Date</th>
            <th>Amount</th>
            <th>Payment</th>
            <th>Order Status</th>
            <th>Delivery</th>
            <th>Assigned On</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $cnt = 0;
          while($o = mysqli_fetch_assoc($orders)):
            $cnt++;
            $cname = $o['cname'] ?: ($o['customer_name'] ?: 'Walk-in');
            $mob   = $o['mobile_no'] ?: ($o['customer_mobile'] ?: '—');
            $stCl  = $o['order_status']==='Delivered' ? 'bg-success'
                   : ($o['order_status']==='Pending'  ? 'bg-warning text-dark'
                   : ($o['order_status']==='Cancelled'? 'bg-danger' : 'bg-info text-dark'));
            $dCl   = ($o['delivery_status']??'')==='Delivered' ? 'bg-success'
                   : (($o['delivery_status']??'')==='Out for Delivery' ? 'bg-warning text-dark' : 'bg-light text-dark border');
          ?>
          <tr>
            <td class="ps-3"><strong style="color:#00695c;">#<?php echo $o['order_id']; ?></strong></td>
            <td>
              <div class="fw-semibold"><?php echo htmlspecialchars($cname); ?></div>
              <small class="text-muted"><?php echo htmlspecialchars($mob); ?></small>
            </td>
            <td><small><?php echo htmlspecialchars($o['city_name'] ?? '—'); ?></small></td>
            <td><small><?php echo date('d M Y', strtotime($o['order_date'])); ?></small></td>
            <td class="fw-bold">₹<?php echo number_format($o['total_amount'],0); ?></td>
            <td>
              <span class="badge <?php echo ($o['payment_status']??'')==='Paid'?'bg-success':'bg-secondary'; ?>" style="font-size:10px;">
                <?php echo htmlspecialchars($o['payment_type'] ?? 'COD'); ?>
              </span>
            </td>
            <td><span class="badge <?php echo $stCl; ?>"><?php echo $o['order_status']; ?></span></td>
            <td>
              <span class="badge <?php echo $dCl; ?>" style="font-size:10px;">
                <?php echo htmlspecialchars($o['delivery_status'] ?? 'Processing'); ?>
              </span>
            </td>
            <td><small class="text-muted"><?php echo $o['assigned_at'] ? date('d M Y', strtotime($o['assigned_at'])) : '—'; ?></small></td>
          </tr>
          <?php endwhile; ?>
          <?php if($cnt===0): ?>
          <tr>
            <td colspan="9" class="text-center py-5 text-muted">
              <i class="bi bi-inbox fs-1 d-block mb-2"></i>
              No orders assigned to you<?php echo $fStatus?" with status \"$fStatus\"":'' ?>.
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="card-footer bg-white py-2 px-3 border-top-0" style="font-size:12px;color:#888;">
      <?php echo $cnt; ?> order<?php echo $cnt!==1?'s':''; ?> found
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>