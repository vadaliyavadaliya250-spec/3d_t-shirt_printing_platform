<?php
session_start();
include '../includes/config.php';
if(!isset($_SESSION['emp_id'])) redirect('login.php');
$eid = (int)$_SESSION['emp_id'];
$success = '';

if($_SERVER['REQUEST_METHOD']==='POST') {
    $name   = sanitize($conn, $_POST['name']);
    $mobile = sanitize($conn, $_POST['mobile']);
    mysqli_query($conn, "UPDATE EMPLOYEE_TABLE SET name='$name', mobile='$mobile' WHERE emp_id=$eid");
    $_SESSION['emp_name'] = $name;
    $success = 'Profile updated successfully!';
}

$emp = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT e.*, c.city_name
     FROM EMPLOYEE_TABLE e
     LEFT JOIN CITY_TABLE c ON e.city_id = c.city_id
     WHERE e.emp_id = $eid"));

// Stats for this employee
$total     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM ORDER_TABLE WHERE assigned_emp_id=$eid"))['c'];
$delivered = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM ORDER_TABLE WHERE assigned_emp_id=$eid AND order_status='Delivered'"))['c'];
$pending   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM ORDER_TABLE WHERE assigned_emp_id=$eid AND order_status='Pending'"))['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>My Profile – Employee | Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'emp_nav.php'; ?>

<div style="margin-left:220px;padding:28px 24px;margin-top:60px;">

  <h4 class="fw-bold mb-4"><i class="bi bi-person-circle me-2"></i>My Profile</h4>

  <div class="row g-4">

    <!-- Profile Card -->
    <div class="col-md-4">
      <div class="card border-0 shadow-sm p-4 text-center" style="border-radius:16px;">
        <div class="rounded-circle text-white mx-auto d-flex align-items-center justify-content-center fw-bold display-5 mb-3"
             style="width:88px;height:88px;background:#00695c;font-size:2rem;">
          <?php echo strtoupper(substr($emp['name'],0,1)); ?>
        </div>
        <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($emp['name']); ?></h5>
        <span class="badge mb-3" style="background:#00695c;">Employee</span>

        <div class="text-start small">
          <div class="mb-2 text-muted"><i class="bi bi-person me-2"></i>@<?php echo htmlspecialchars($emp['username']); ?></div>
          <div class="mb-2 text-muted"><i class="bi bi-envelope me-2"></i><?php echo htmlspecialchars($emp['email']); ?></div>
          <div class="mb-2 text-muted"><i class="bi bi-telephone me-2"></i><?php echo htmlspecialchars($emp['mobile'] ?? 'Not set'); ?></div>
          <div class="text-muted"><i class="bi bi-geo-alt me-2"></i><?php echo htmlspecialchars($emp['city_name'] ?? 'N/A'); ?></div>
        </div>
        <hr>
        <div class="row g-2 text-center mt-1">
          <div class="col-4">
            <div class="fw-bold fs-5" style="color:#00695c;"><?php echo $total; ?></div>
            <div class="text-muted" style="font-size:10px;">Total</div>
          </div>
          <div class="col-4">
            <div class="fw-bold fs-5 text-success"><?php echo $delivered; ?></div>
            <div class="text-muted" style="font-size:10px;">Delivered</div>
          </div>
          <div class="col-4">
            <div class="fw-bold fs-5 text-warning"><?php echo $pending; ?></div>
            <div class="text-muted" style="font-size:10px;">Pending</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Form -->
    <div class="col-md-8">
      <div class="card border-0 shadow-sm p-4" style="border-radius:16px;">
        <h6 class="fw-bold mb-4">Edit Profile</h6>
        <?php if($success): ?>
        <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i><?php echo $success; ?></div>
        <?php endif; ?>
        <form method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Full Name</label>
              <input type="text" name="name" class="form-control"
                     value="<?php echo htmlspecialchars($emp['name']); ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Mobile</label>
              <input type="text" name="mobile" class="form-control"
                     value="<?php echo htmlspecialchars($emp['mobile'] ?? ''); ?>"
                     placeholder="Enter mobile number">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Username</label>
              <input type="text" class="form-control"
                     value="<?php echo htmlspecialchars($emp['username']); ?>" disabled>
              <div class="form-text">Username cannot be changed.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Email</label>
              <input type="email" class="form-control"
                     value="<?php echo htmlspecialchars($emp['email']); ?>" disabled>
              <div class="form-text">Contact admin to change email.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">City</label>
              <input type="text" class="form-control"
                     value="<?php echo htmlspecialchars($emp['city_name'] ?? 'N/A'); ?>" disabled>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Member Since</label>
              <input type="text" class="form-control"
                     value="<?php echo date('d M Y', strtotime($emp['created_at'])); ?>" disabled>
            </div>
          </div>
          <div class="mt-4">
            <button type="submit" class="btn text-white fw-bold px-5" style="background:#00695c;">
              <i class="bi bi-save me-2"></i>Save Changes
            </button>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>