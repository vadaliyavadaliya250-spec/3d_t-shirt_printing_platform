<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');

$employees = mysqli_query($conn,
    "SELECT e.*, c.city_name
     FROM EMPLOYEE_TABLE e
     LEFT JOIN CITY_TABLE c ON e.city_id = c.city_id
     ORDER BY e.name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Employee Profiles – Admin | Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .emp-card {
      border-radius: 16px; border: none;
      box-shadow: 0 3px 14px rgba(0,0,0,.08);
      transition: transform .15s, box-shadow .15s;
    }
    .emp-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,.12); }
    .avatar {
      width: 68px; height: 68px; border-radius: 50%;
      background: linear-gradient(135deg, #004d40, #00695c);
      color: #fff; font-size: 1.8rem; font-weight: 800;
      display: flex; align-items: center; justify-content: center;
    }
    .stat-pill {
      border-radius: 20px; padding: 4px 12px;
      font-size: 11px; font-weight: 700;
    }
    .recent-order-row { font-size: 12px; }
  </style>
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>

<div class="admin-content" style="margin-top:60px;">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-1"><i class="bi bi-people me-2"></i>Employee Profiles</h4>
      <small class="text-muted">All employees with their assigned orders and performance</small>
    </div>
    <div class="d-flex gap-2">
      <a href="orders.php" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-bag me-1"></i>Back to Orders
      </a>
      <a href="employees.php" class="btn btn-success btn-sm">
        <i class="bi bi-person-plus me-1"></i>Manage Employees
      </a>
    </div>
  </div>

  <?php
  $empCount = mysqli_num_rows($employees);
  if($empCount === 0):
  ?>
  <div class="text-center py-5">
    <i class="bi bi-people fs-1 text-muted d-block mb-3"></i>
    <p class="text-muted">No employees found. <a href="employees.php">Add employees →</a></p>
  </div>
  <?php else: ?>

  <div class="row g-4">
  <?php
  mysqli_data_seek($employees, 0);
  while($e = mysqli_fetch_assoc($employees)):
    $eid = $e['emp_id'];

    // Stats for this employee (assigned orders)
    $total     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM ORDER_TABLE WHERE assigned_emp_id=$eid"))['c'];
    $pending   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM ORDER_TABLE WHERE assigned_emp_id=$eid AND order_status='Pending'"))['c'];
    $delivered = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM ORDER_TABLE WHERE assigned_emp_id=$eid AND order_status='Delivered'"))['c'];
    $inprog    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM ORDER_TABLE WHERE assigned_emp_id=$eid AND order_status NOT IN ('Pending','Delivered','Cancelled')"))['c'];

    // Recent 3 assigned orders
    $recent = mysqli_query($conn,
        "SELECT o.order_id, o.order_status, o.total_amount, o.assigned_at, cu.name AS cname
         FROM ORDER_TABLE o
         LEFT JOIN CUSTOMER_TABLE cu ON o.c_id = cu.c_id
         WHERE o.assigned_emp_id = $eid
         ORDER BY o.assigned_at DESC LIMIT 3");
  ?>
  <div class="col-md-6 col-xl-4">
    <div class="emp-card card p-4">

      <!-- Header: Avatar + Name -->
      <div class="d-flex align-items-center gap-3 mb-3">
        <div class="avatar"><?php echo strtoupper(substr($e['name'],0,1)); ?></div>
        <div class="flex-grow-1">
          <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($e['name']); ?></h6>
          <div class="text-muted small">@<?php echo htmlspecialchars($e['username']); ?></div>
          <span class="badge mt-1" style="background:#00695c;font-size:10px;">Employee</span>
        </div>
        <a href="employees.php?edit=<?php echo $eid; ?>" class="btn btn-sm btn-outline-secondary" title="Edit Employee">
          <i class="bi bi-pencil"></i>
        </a>
      </div>

      <!-- Contact Info -->
      <div class="mb-3 small">
        <div class="text-muted mb-1"><i class="bi bi-envelope me-2"></i><?php echo htmlspecialchars($e['email']); ?></div>
        <div class="text-muted mb-1"><i class="bi bi-telephone me-2"></i><?php echo htmlspecialchars($e['mobile'] ?? 'Not set'); ?></div>
        <div class="text-muted"><i class="bi bi-geo-alt me-2"></i><?php echo htmlspecialchars($e['city_name'] ?? 'N/A'); ?></div>
      </div>

      <hr class="my-2">

      <!-- Order Stats -->
      <div class="mb-3">
        <div class="small fw-bold text-muted mb-2 text-uppercase" style="letter-spacing:.5px;">Order Stats</div>
        <div class="d-flex gap-2 flex-wrap">
          <span class="stat-pill" style="background:#e0f2f1;color:#004d40;">
            📋 <?php echo $total; ?> Total
          </span>
          <span class="stat-pill" style="background:#fff8e1;color:#856404;">
            ⏳ <?php echo $pending; ?> Pending
          </span>
          <span class="stat-pill" style="background:#e3f2fd;color:#0d47a1;">
            🚚 <?php echo $inprog; ?> In Progress
          </span>
          <span class="stat-pill" style="background:#e8f5e9;color:#1b5e20;">
            ✅ <?php echo $delivered; ?> Delivered
          </span>
        </div>
      </div>

      <!-- Recent Assigned Orders -->
      <?php
      $recentRows = [];
      while($r = mysqli_fetch_assoc($recent)) $recentRows[] = $r;
      if(count($recentRows) > 0):
      ?>
      <div>
        <div class="small fw-bold text-muted mb-2 text-uppercase" style="letter-spacing:.5px;">Recent Assigned Orders</div>
        <?php foreach($recentRows as $r):
          $stCl = $r['order_status']==='Delivered' ? 'bg-success'
                : ($r['order_status']==='Pending'  ? 'bg-warning text-dark'
                : ($r['order_status']==='Cancelled'? 'bg-danger' : 'bg-info text-dark'));
        ?>
        <div class="d-flex justify-content-between align-items-center recent-order-row mb-1 pb-1 border-bottom">
          <span style="color:#00695c;font-weight:700;">#<?php echo $r['order_id']; ?></span>
          <span class="text-muted"><?php echo htmlspecialchars($r['cname'] ?? 'Walk-in'); ?></span>
          <span class="fw-bold">₹<?php echo number_format($r['total_amount'],0); ?></span>
          <span class="badge <?php echo $stCl; ?>" style="font-size:9px;"><?php echo $r['order_status']; ?></span>
        </div>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
      <div class="text-center text-muted small py-2">
        <i class="bi bi-inbox me-1"></i>No orders assigned yet
      </div>
      <?php endif; ?>

      <!-- Assign Button -->
      <div class="mt-3 pt-2 border-top">
        <a href="orders.php" class="btn btn-sm w-100 text-white fw-semibold" style="background:#00695c;">
          <i class="bi bi-bag-plus me-1"></i>Assign Orders to <?php echo htmlspecialchars(explode(' ',$e['name'])[0]); ?>
        </a>
      </div>

    </div>
  </div>
  <?php endwhile; ?>
  </div><!-- /row -->
  <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>