<?php
session_start();
include '../includes/config.php';
if(!isset($_SESSION['emp_id'])) redirect('login.php');
$eid = (int)$_SESSION['emp_id'];

// Stats: only orders assigned to this employee by admin
$total     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM ORDER_TABLE WHERE assigned_emp_id=$eid"))['c'];
$pending   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM ORDER_TABLE WHERE assigned_emp_id=$eid AND order_status='Pending'"))['c'];
$delivered = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM ORDER_TABLE WHERE assigned_emp_id=$eid AND order_status='Delivered'"))['c'];
$inprog    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM ORDER_TABLE WHERE assigned_emp_id=$eid AND order_status NOT IN ('Delivered','Cancelled')"))['c'];

$recent = mysqli_query($conn,
    "SELECT o.*, cu.name AS cname, cu.mobile_no
     FROM ORDER_TABLE o
     LEFT JOIN CUSTOMER_TABLE cu ON o.c_id = cu.c_id
     WHERE o.assigned_emp_id = $eid
     ORDER BY o.assigned_at DESC
     LIMIT 6");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard – Employee | Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .stat-card { background:#fff; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,.07); padding:20px; }
    .stat-icon  { width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center; }
  </style>
</head>
<body style="background:#f1f3f9;">
<?php include 'emp_nav.php'; ?>

<div style="margin-left:220px;padding:28px 24px;margin-top:60px;">

  <div class="mb-4">
    <h4 class="fw-bold mb-1">Welcome, <?php echo htmlspecialchars($_SESSION['emp_name']); ?>! 👋</h4>
    <p class="text-muted mb-0">Here are your assigned orders for today.</p>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#e0f2f1;"><i class="bi bi-bag fs-4" style="color:#00695c;"></i></div>
          <div><div class="fw-bold fs-3"><?php echo $total; ?></div><div class="text-muted small">Assigned</div></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#fff8e1;"><i class="bi bi-hourglass-split fs-4 text-warning"></i></div>
          <div><div class="fw-bold fs-3"><?php echo $pending; ?></div><div class="text-muted small">Pending</div></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#e3f2fd;"><i class="bi bi-truck fs-4 text-primary"></i></div>
          <div><div class="fw-bold fs-3"><?php echo $inprog; ?></div><div class="text-muted small">In Progress</div></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#e8f5e9;"><i class="bi bi-check-circle fs-4 text-success"></i></div>
          <div><div class="fw-bold fs-3"><?php echo $delivered; ?></div><div class="text-muted small">Delivered</div></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="row g-3 mb-4">
    <div class="col-12"><h6 class="fw-bold">Quick Actions</h6></div>
    <div class="col-6 col-md-3">
      <a href="my_orders.php" class="btn w-100 py-3 text-white fw-bold" style="background:#00695c;">
        <i class="bi bi-bag-check fs-4 d-block mb-1"></i>My Orders
      </a>
    </div>
    <div class="col-6 col-md-3">
      <a href="deliveries.php" class="btn btn-outline-primary w-100 py-3 fw-bold">
        <i class="bi bi-truck fs-4 d-block mb-1"></i>Deliveries
      </a>
    </div>
    <div class="col-6 col-md-3">
      <a href="profile.php" class="btn btn-outline-secondary w-100 py-3 fw-bold">
        <i class="bi bi-person-circle fs-4 d-block mb-1"></i>My Profile
      </a>
    </div>
  </div>

  <!-- Recent Assigned Orders -->
  <div class="card border-0 shadow-sm" style="border-radius:14px;overflow:hidden;">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
      <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-success"></i>Recently Assigned Orders</h6>
      <a href="my_orders.php" class="btn btn-sm btn-outline-success">View All</a>
    </div>
    <div class="card-body p-0">
      <table class="table mb-0" style="font-size:13px;">
        <thead class="table-light">
          <tr>
            <th class="ps-3">Order ID</th>
            <th>Customer</th>
            <th>Mobile</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Assigned On</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $cnt = 0;
          while($o = mysqli_fetch_assoc($recent)):
            $cnt++;
            $cname = $o['cname'] ?: ($o['customer_name'] ?: 'Walk-in');
            $mob   = $o['mobile_no'] ?: ($o['customer_mobile'] ?: '—');
            $stCl  = $o['order_status']==='Delivered' ? 'bg-success'
                   : ($o['order_status']==='Pending'  ? 'bg-warning text-dark'
                   : ($o['order_status']==='Cancelled'? 'bg-danger' : 'bg-info text-dark'));
          ?>
          <tr>
            <td class="ps-3"><strong style="color:#00695c;">#<?php echo $o['order_id']; ?></strong></td>
            <td><?php echo htmlspecialchars($cname); ?></td>
            <td><?php echo htmlspecialchars($mob); ?></td>
            <td class="fw-bold">₹<?php echo number_format($o['total_amount'],0); ?></td>
            <td><span class="badge <?php echo $stCl; ?>"><?php echo $o['order_status']; ?></span></td>
            <td><small class="text-muted"><?php echo $o['assigned_at'] ? date('d M, h:i A', strtotime($o['assigned_at'])) : '—'; ?></small></td>
          </tr>
          <?php endwhile; ?>
          <?php if($cnt === 0): ?>
          <tr>
            <td colspan="6" class="text-center py-5 text-muted">
              <i class="bi bi-inbox fs-1 d-block mb-2"></i>
              No orders assigned yet. Wait for the admin to assign orders.
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>