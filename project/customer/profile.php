<?php
session_start();
include '../includes/config.php';
if(!isCustomerLoggedIn()) redirect('../login.php');
$cid = $_SESSION['customer_id'];
$success = ''; $error = '';

if($_SERVER['REQUEST_METHOD']==='POST') {
    $name   = sanitize($conn,$_POST['name']);
    $mobile = sanitize($conn,$_POST['mobile_no']);
    $city   = (int)$_POST['city_id'];
    mysqli_query($conn,"UPDATE CUSTOMER_TABLE SET name='$name',mobile_no='$mobile',city_id=$city WHERE c_id=$cid");
    $_SESSION['customer_name'] = $name;
    $success = 'Profile updated successfully!';
}

$cust = mysqli_fetch_assoc(mysqli_query($conn,"SELECT cu.*,ci.city_name FROM CUSTOMER_TABLE cu LEFT JOIN CITY_TABLE ci ON cu.city_id=ci.city_id WHERE cu.c_id=$cid"));
$cities = mysqli_query($conn,"SELECT * FROM CITY_TABLE");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Profile – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f8f9fa;">
<?php include 'dashboard_nav.php'; ?>
<div class="cust-content" style="margin-top:60px;">
  <h4 class="fw-bold mb-4"><i class="bi bi-person"></i> My Profile</h4>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card border-0 shadow-sm p-4 text-center">
        <div class="rounded-circle bg-primary text-white mx-auto d-flex align-items-center justify-content-center fw-bold display-4 mb-3" style="width:90px;height:90px;">
          <?php echo strtoupper(substr($cust['name'],0,1)); ?>
        </div>
        <h5 class="fw-bold"><?php echo htmlspecialchars($cust['name']); ?></h5>
        <p class="text-muted small"><?php echo htmlspecialchars($cust['email']); ?></p>
        <span class="badge bg-success">Active Customer</span>
        <hr>
        <p class="text-muted small mb-1"><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($cust['mobile_no']); ?></p>
        <p class="text-muted small mb-0"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($cust['city_name'] ?? 'N/A'); ?></p>
      </div>
    </div>
    <div class="col-md-8">
      <div class="card border-0 shadow-sm p-4">
        <h6 class="fw-bold mb-3">Edit Profile</h6>
        <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
        <form method="POST">
          <div class="mb-3">
            <label class="form-label fw-semibold">Full Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($cust['name']); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" class="form-control" value="<?php echo htmlspecialchars($cust['email']); ?>" disabled>
            <div class="form-text">Email cannot be changed</div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Mobile Number</label>
            <input type="text" name="mobile_no" class="form-control" value="<?php echo htmlspecialchars($cust['mobile_no']); ?>" required>
          </div>
          <div class="mb-4">
            <label class="form-label fw-semibold">City</label>
            <select name="city_id" class="form-select">
              <?php while($c = mysqli_fetch_assoc($cities)): ?>
              <option value="<?php echo $c['city_id']; ?>" <?php echo $c['city_id']==$cust['city_id']?'selected':''; ?>>
                <?php echo htmlspecialchars($c['city_name']); ?>
              </option>
              <?php endwhile; ?>
            </select>
          </div>
          <button class="btn btn-primary px-4">Update Profile</button>
        </form>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
