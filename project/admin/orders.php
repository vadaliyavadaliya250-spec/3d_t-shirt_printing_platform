<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');

// ── Assign order to employee ──
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['assign_order'])) {
    $oid   = (int)$_POST['order_id'];
    $empid = (int)$_POST['assigned_emp_id'];
    $now   = date('Y-m-d H:i:s');
    mysqli_query($conn, "UPDATE ORDER_TABLE SET assigned_emp_id=$empid, assigned_at='$now' WHERE order_id=$oid");
    // Also update delivery table so delivery links to employee
    $dcheck = mysqli_fetch_assoc(mysqli_query($conn,"SELECT delivery_id FROM DELIVERY_TABLE WHERE order_id=$oid"));
    if($dcheck) {
        mysqli_query($conn, "UPDATE DELIVERY_TABLE SET assigned_emp_id=$empid WHERE order_id=$oid");
    } else {
        mysqli_query($conn, "INSERT INTO DELIVERY_TABLE (order_id, assigned_emp_id, delivery_status) VALUES ($oid,$empid,'Processing')");
    }
    $_SESSION['ord_msg'] = "Order #$oid assigned successfully.";
    header("Location: orders.php"); exit;
}

// ── Update status ──
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_status'])) {
    $oid    = (int)$_POST['order_id'];
    $status = sanitize($conn, $_POST['order_status']);
    $del    = sanitize($conn, $_POST['delivery_status']);
    mysqli_query($conn, "UPDATE ORDER_TABLE SET order_status='$status' WHERE order_id=$oid");
    mysqli_query($conn, "UPDATE DELIVERY_TABLE SET delivery_status='$del' WHERE order_id=$oid");
    if($del === 'Delivered') {
        $today = date('Y-m-d');
        mysqli_query($conn, "UPDATE DELIVERY_TABLE SET delivery_date='$today' WHERE order_id=$oid");
        mysqli_query($conn, "UPDATE ORDER_TABLE SET order_status='Delivered' WHERE order_id=$oid");
        mysqli_query($conn, "UPDATE PAYMENT_TABLE SET payment_status='Paid' WHERE order_id=$oid");
    }
    $_SESSION['ord_msg'] = "Order #$oid status updated.";
    header("Location: orders.php"); exit;
}

// ── Filters ──
$where = "WHERE 1=1";
$fStatus = $_GET['status'] ?? '';
if($fStatus) $where .= " AND o.order_status='" . sanitize($conn,$fStatus) . "'";

$orders = mysqli_query($conn,
    "SELECT o.*, cu.name AS cname, cu.email, cu.mobile_no,
            p.payment_type, p.payment_status,
            d.delivery_status,
            e.name AS emp_name
     FROM ORDER_TABLE o
     JOIN CUSTOMER_TABLE cu ON o.c_id = cu.c_id
     LEFT JOIN PAYMENT_TABLE p  ON o.order_id = p.order_id
     LEFT JOIN DELIVERY_TABLE d ON o.order_id = d.order_id
     LEFT JOIN EMPLOYEE_TABLE e ON o.assigned_emp_id = e.emp_id
     $where
     ORDER BY o.order_date DESC");

$employees = mysqli_query($conn, "SELECT emp_id, name, mobile FROM EMPLOYEE_TABLE ORDER BY name");
$empList = [];
while($e = mysqli_fetch_assoc($employees)) $empList[] = $e;

$statuses = ['Pending','Confirmed','Shipped','Delivered','Cancelled'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Orders – Admin | Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .orders-table th { font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.4px; background:#f8f9fa; }
    .orders-table td { font-size:13px; vertical-align:middle; }
    .orders-table tbody tr:hover { background:#f9f9ff; }
    .emp-badge { background:#e0f2f1; color:#004d40; font-size:10px; border-radius:20px; padding:3px 8px; font-weight:700; }
    .unassigned { background:#fff3cd; color:#856404; font-size:10px; border-radius:20px; padding:3px 8px; font-weight:600; }
  </style>
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>

<div class="admin-content" style="margin-top:60px;">

  <?php if(isset($_SESSION['ord_msg'])): ?>
  <div class="alert alert-success alert-dismissible fade show fw-semibold" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i><?php echo $_SESSION['ord_msg']; unset($_SESSION['ord_msg']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-bag me-2"></i>Order Management</h4>
    <a href="employee_profiles.php" class="btn btn-outline-success btn-sm">
      <i class="bi bi-people me-1"></i>Employee Profiles
    </a>
  </div>

  <!-- Status Filter Tabs -->
  <div class="d-flex gap-2 mb-4 flex-wrap">
    <a href="orders.php" class="btn btn-sm <?php echo !$fStatus?'btn-primary':'btn-outline-secondary'; ?>">All</a>
    <?php foreach($statuses as $s): ?>
    <a href="orders.php?status=<?php echo urlencode($s); ?>"
       class="btn btn-sm <?php echo $fStatus===$s?'btn-primary':'btn-outline-secondary'; ?>">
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
            <th>Date</th>
            <th>Amount</th>
            <th>Payment</th>
            <th>Order Status</th>
            <th>Delivery</th>
            <th>Assigned To</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while($o = mysqli_fetch_assoc($orders)):
            $stCl = $o['order_status']==='Delivered' ? 'bg-success'
                  : ($o['order_status']==='Pending'  ? 'bg-warning text-dark'
                  : ($o['order_status']==='Cancelled'? 'bg-danger' : 'bg-info text-dark'));
          ?>
          <tr>
            <td class="ps-3"><strong>#<?php echo $o['order_id']; ?></strong></td>
            <td>
              <div class="fw-semibold"><?php echo htmlspecialchars($o['cname']); ?></div>
              <small class="text-muted"><?php echo htmlspecialchars($o['mobile_no']); ?></small>
            </td>
            <td><small><?php echo date('d M Y', strtotime($o['order_date'])); ?></small></td>
            <td class="fw-bold">₹<?php echo number_format($o['total_amount'],0); ?></td>
            <td>
              <span class="badge <?php echo ($o['payment_status']??'')==='Paid'?'bg-success':'bg-secondary'; ?>" style="font-size:10px;">
                <?php echo htmlspecialchars($o['payment_type'] ?? 'COD'); ?>
              </span>
            </td>
            <td><span class="badge <?php echo $stCl; ?>"><?php echo $o['order_status']; ?></span></td>
            <td><small><?php echo htmlspecialchars($o['delivery_status'] ?? 'Processing'); ?></small></td>
            <td>
              <?php if(!empty($o['emp_name'])): ?>
                <span class="emp-badge"><i class="bi bi-person-check me-1"></i><?php echo htmlspecialchars($o['emp_name']); ?></span>
                <?php if($o['assigned_at']): ?>
                <div style="font-size:10px;color:#aaa;margin-top:2px;"><?php echo date('d M, h:i A', strtotime($o['assigned_at'])); ?></div>
                <?php endif; ?>
              <?php else: ?>
                <span class="unassigned">⚠ Unassigned</span>
              <?php endif; ?>
            </td>
            <td>
              <div class="d-flex gap-1">
                <!-- Assign Button -->
                <button class="btn btn-sm btn-outline-success"
                        data-bs-toggle="modal" data-bs-target="#assignModal"
                        data-oid="<?php echo $o['order_id']; ?>"
                        data-empid="<?php echo $o['assigned_emp_id'] ?? ''; ?>"
                        title="Assign to Employee">
                  <i class="bi bi-person-plus"></i>
                </button>
                <!-- Status Button -->
                <button class="btn btn-sm btn-outline-primary"
                        data-bs-toggle="modal" data-bs-target="#statusModal"
                        data-oid="<?php echo $o['order_id']; ?>"
                        data-ostatus="<?php echo $o['order_status']; ?>"
                        data-dstatus="<?php echo $o['delivery_status'] ?? 'Processing'; ?>"
                        title="Update Status">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <!-- View -->
                <a href="order_detail.php?id=<?php echo $o['order_id']; ?>"
                   class="btn btn-sm btn-outline-secondary" title="View Detail">
                  <i class="bi bi-eye"></i>
                </a>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ── Assign Employee Modal ── -->
<div class="modal fade" id="assignModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
      <div class="modal-header border-0 py-3 px-4" style="background:linear-gradient(135deg,#004d40,#00695c);color:#fff;">
        <h6 class="modal-title fw-bold"><i class="bi bi-person-plus me-2"></i>Assign Order to Employee</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
        <div class="modal-body px-4 py-3">
          <input type="hidden" name="order_id" id="assign_oid">
          <p class="text-muted small mb-3">Select an employee to handle delivery of <strong id="assign_order_label"></strong></p>
          <label class="form-label fw-semibold">Select Employee</label>
          <select name="assigned_emp_id" id="assign_emp_select" class="form-select" required>
            <option value="">-- Choose Employee --</option>
            <?php foreach($empList as $e): ?>
            <option value="<?php echo $e['emp_id']; ?>">
              <?php echo htmlspecialchars($e['name']); ?>
              <?php if($e['mobile']): ?> – <?php echo htmlspecialchars($e['mobile']); ?><?php endif; ?>
            </option>
            <?php endforeach; ?>
          </select>
          <?php if(count($empList)===0): ?>
          <div class="alert alert-warning mt-2 small">No employees found. <a href="employees.php">Add employees first.</a></div>
          <?php endif; ?>
        </div>
        <div class="modal-footer border-0 px-4">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="assign_order" class="btn text-white fw-bold px-4" style="background:#00695c;">
            <i class="bi bi-person-check me-1"></i>Assign
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ── Update Status Modal ── -->
<div class="modal fade" id="statusModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
      <div class="modal-header border-0">
        <h6 class="modal-title fw-bold">Update Order Status</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
        <div class="modal-body">
          <input type="hidden" name="order_id" id="modal_oid">
          <div class="mb-3">
            <label class="form-label fw-semibold">Order Status</label>
            <select name="order_status" id="modal_ostatus" class="form-select">
              <?php foreach($statuses as $s): ?>
              <option value="<?php echo $s; ?>"><?php echo $s; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Delivery Status</label>
            <select name="delivery_status" id="modal_dstatus" class="form-select">
              <?php foreach(['Processing','Shipped','In Transit','Out for Delivery','Delivered'] as $s): ?>
              <option value="<?php echo $s; ?>"><?php echo $s; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="update_status" class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Assign modal
document.getElementById('assignModal').addEventListener('show.bs.modal', function(e) {
  const btn = e.relatedTarget;
  const oid   = btn.dataset.oid;
  const empid = btn.dataset.empid;
  document.getElementById('assign_oid').value          = oid;
  document.getElementById('assign_order_label').textContent = 'Order #' + oid;
  const sel = document.getElementById('assign_emp_select');
  if(empid) sel.value = empid;
});

// Status modal
document.getElementById('statusModal').addEventListener('show.bs.modal', function(e) {
  const btn = e.relatedTarget;
  document.getElementById('modal_oid').value     = btn.dataset.oid;
  document.getElementById('modal_ostatus').value = btn.dataset.ostatus;
  document.getElementById('modal_dstatus').value = btn.dataset.dstatus;
});
</script>
</body>
</html>