<?php
session_start();
include 'includes/config.php';

if(isCustomerLoggedIn()) redirect('customer/dashboard.php');

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($conn, $_POST['email']);
    $pass_plain = sanitize($conn, $_POST['password']);
    $pass_md5   = md5($pass_plain);
    // Support both plain text and MD5 hashed passwords
    $res = mysqli_query($conn, "SELECT * FROM CUSTOMER_TABLE WHERE email='$email' AND (password='$pass_plain' OR password='$pass_md5')");
    if(mysqli_num_rows($res) > 0) {
        $cust = mysqli_fetch_assoc($res);
        $_SESSION['customer_id'] = $cust['c_id'];
        $_SESSION['customer_name'] = $cust['name'];
        redirect('customer/dashboard.php');
    } else {
        $error = 'Invalid email or password!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="background:linear-gradient(135deg,#e8eaf6,#bbdefb);">
<?php include 'includes/header.php'; ?>

<div class="container">
  <div class="card auth-card p-4">
    <div class="text-center mb-4">
      <div class="fs-1">🏏</div>
      <h3 class="fw-bold">Customer Login</h3>
      <p class="text-muted small">Welcome back to Dhruvi Sports</p>
    </div>
    <?php if($error): ?>
      <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Email Address</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" name="email" class="form-control" placeholder="Enter email" required>
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
      </div>
      <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Login</button>
    </form>
    <p class="text-center mt-3 small">Don't have an account? <a href="register.php">Register here</a></p>
    <hr>
    <p class="text-center small"><a href="admin/login.php" class="text-muted">Admin Login →</a> | <a href="employee/login.php" class="text-muted">Employee Login →</a></p>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
