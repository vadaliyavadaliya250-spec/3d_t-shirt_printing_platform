<?php
session_start();
include '../includes/config.php';
if(!isset($_SESSION['emp_id'])) redirect('login.php');
$eid = (int)$_SESSION['emp_id'];

// Update delivery status
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_delivery'])) {
    $oid   = (int)$_POST['order_id'];
    $delst = sanitize($conn, $_POST['delivery_status']);

    // Verify this order is actually assigned to this employee
    $check = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT order_id FROM ORDER_TABLE WHERE order_id=$oid AND assigned_emp_id=$eid"));
    if($check) {
        mysqli_query($conn, "UPDATE DELIVERY_TABLE SET delivery_status='$delst' WHERE order_id=$oid");
        if($delst === 'Delivered') {
            $today = date('Y-m-d');
            mysqli_query($conn, "UPDATE DELIVERY_TABLE SET delivery_date='$today' WHERE order_id=$oid");
            mysqli_query($conn, "UPDATE ORDER_TABLE SET order_status='Delivered' WHERE order_id=$oid");
            mysqli_query($conn, "UPDATE PAYMENT_TABLE SET payment_status='Paid' WHERE order_id=$oid");
        }
        $_SESSION['del_msg'] = "Delivery status updated for Order #$oid.";
    }
    header("Location: deliveries.php"); exit;
}

$deliveries = mysqli_query($conn,
    "SELECT d.*, o.total_amount, o.order_status, o.order_type,
            o.customer_name, o.customer_mobile, o.customer_address,
            o.assigned_at,
            cu.name AS cname, cu.mobile_no, cu.email,
            ci.city_name,
            p.payment_type, p.payment_status
     FROM ORDER_TABLE o
     LEFT JOIN DELIVERY_TABLE d  ON o.order_id = d.order_id
     LEFT JOIN CUSTOMER_TABLE cu ON o.c_id = cu.c_id
     LEFT JOIN CITY_TABLE ci     ON cu.city_id = ci.city_id
     LEFT JOIN PAYMENT_TABLE p   ON o.order_id = p.order_id
     WHERE o.assigned_emp_id = $eid
     ORDER BY o.assigned_at DESC");

$delStatuses = ['Processing','Shipped','In Transit','Out for Delivery','Delivered'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Deliveries – Employee | Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .delivery-card {
      border-radius: 14px; border: none;
      box-shadow: 0 2px 12px rgba(0,0,0,.08);
      transition: transform .15s;
    }
    .delivery-card:hover { transform: translateY(-2px); }
    .step-bar { display:flex; gap:0; margin:10px 0; }
    .step-bar .step {
      flex:1; height:5px; border-radius:3px;
      background:#e0e0e0; margin-right:3px;
    }
    .step-bar .step.done { background:#00695c; }
    .step-bar .step.current { background:#ffc107; }
  </style>
</head>
<body style="background:#f1f3f9;">
<?php include 'emp_nav.php'; ?>

<div style="margin-left:220px;padding:28px 24px;margin-top:60px;">

  <div class="mb-4">
    <h4 class="fw-bold mb-1"><i class="bi bi-truck me-2"></i>My Deliveries</h4>
    <small class="text-muted">Update delivery status for orders assigned to you</small>
  </div>

  <?php if(isset($_SESSION['del_msg'])): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i><?php echo $_SESSION['del_msg']; unset($_SESSION['del_msg']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <?php
  $cnt = 0;
  $rows = [];
  while($d = mysqli_fetch_assoc($deliveries)) $rows[] = $d;
  ?>

  <?php if(count($rows)===0): ?>
  <div class="text-center py-5 text-muted">
    <i class="bi bi-truck fs-1 d-block mb-3"></i>
    No deliveries assigned to you yet.
  </div>
  <?php endif; ?>

  <div class="row g-3">
  <?php foreach($rows as $d):
    $cnt++;
    $cname  = $d['cname'] ?: ($d['customer_name'] ?: 'Walk-in');
    $mob    = $d['mobile_no'] ?: ($d['customer_mobile'] ?: '—');
    $city   = $d['city_name'] ?? ($d['customer_address'] ?? '—');
    $delSt  = $d['delivery_status'] ?? 'Processing';
    $ordSt  = $d['order_status'];
    $isDone = ($delSt === 'Delivered');

    // Step progress
    $stepIdx  = array_search($delSt, $delStatuses);
    if($stepIdx === false) $stepIdx = 0;

    $stBadge = $isDone ? 'bg-success' : ($delSt==='Out for Delivery' ? 'bg-warning text-dark' : 'bg-info text-dark');
  ?>
  <div class="col-md-6 col-lg-4">
    <div class="delivery-card card p-4">

      <!-- Header -->
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <span class="fw-bold fs-6" style="color:#00695c;">#<?php echo $d['order_id']; ?></span>
          <?php if(!empty($d['order_type'])): ?>
          <span class="badge bg-light text-dark border ms-1" style="font-size:10px;"><?php echo htmlspecialchars($d['order_type']); ?></span>
          <?php endif; ?>
        </div>
        <span class="badge <?php echo $stBadge; ?>"><?php echo htmlspecialchars($delSt); ?></span>
      </div>

      <!-- Progress bar -->
      <div class="step-bar mb-3">
        <?php foreach($delStatuses as $i=>$s): ?>
        <div class="step <?php echo $i < $stepIdx ? 'done' : ($i===$stepIdx ? 'current' : ''); ?>"></div>
        <?php endforeach; ?>
      </div>

      <!-- Customer info -->
      <div class="mb-3">
        <div class="fw-semibold mb-1"><i class="bi bi-person-circle me-1 text-success"></i><?php echo htmlspecialchars($cname); ?></div>
        <div class="small text-muted mb-1"><i class="bi bi-telephone me-1"></i><?php echo htmlspecialchars($mob); ?></div>
        <div class="small text-muted mb-1"><i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($city); ?></div>
        <?php if(!empty($d['email'])): ?>
        <div class="small text-muted"><i class="bi bi-envelope me-1"></i><?php echo htmlspecialchars($d['email']); ?></div>
        <?php endif; ?>
      </div>

      <!-- Amount & Payment -->
      <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded" style="background:#f0faf8;">
        <div>
          <div class="small text-muted">Amount</div>
          <div class="fw-bold text-success fs-6">₹<?php echo number_format($d['total_amount'],0); ?></div>
        </div>
        <div class="text-end">
          <div class="small text-muted">Payment</div>
          <span class="badge <?php echo ($d['payment_status']??'')==='Paid'?'bg-success':'bg-warning text-dark'; ?>" style="font-size:11px;">
            <?php echo htmlspecialchars($d['payment_type']??'COD'); ?> –
            <?php echo htmlspecialchars($d['payment_status']??'Pending'); ?>
          </span>
        </div>
      </div>

      <!-- Assigned On -->
      <?php if(!empty($d['assigned_at'])): ?>
      <div class="small text-muted mb-3">
        <i class="bi bi-clock me-1"></i>Assigned: <?php echo date('d M Y, h:i A', strtotime($d['assigned_at'])); ?>
      </div>
      <?php endif; ?>

      <!-- Update form or Delivered message -->
      <?php if(!$isDone): ?>
      <form method="POST" class="d-flex gap-2">
        <input type="hidden" name="order_id" value="<?php echo $d['order_id']; ?>">
        <select name="delivery_status" class="form-select form-select-sm">
          <?php foreach($delStatuses as $s): ?>
          <option <?php echo $delSt===$s?'selected':''; ?>><?php echo $s; ?></option>
          <?php endforeach; ?>
        </select>
        <button name="update_delivery" class="btn btn-sm text-white fw-bold px-3"
                style="background:#00695c;white-space:nowrap;">Update</button>
      </form>
      <?php else: ?>
      <div class="text-success fw-semibold small">
        <i class="bi bi-check-circle-fill me-1"></i>
        Delivered<?php echo $d['delivery_date'] ? ' on '.date('d M Y',strtotime($d['delivery_date'])) : ''; ?>
      </div>
      <?php endif; ?>

    </div>
  </div>
  <?php endforeach; ?>
  </div><!-- /row -->

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>