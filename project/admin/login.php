<?php
session_start();
include '../includes/config.php';
if(isAdminLoggedIn()) redirect('dashboard.php');

$error = '';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $user = sanitize($conn,$_POST['username']);
    $pass_plain = sanitize($conn,$_POST['password']);
    $pass_md5   = md5($pass_plain);
    // Support both plain text and MD5 hashed passwords
    $res = mysqli_query($conn,"SELECT * FROM ADMIN_TABLE WHERE username='$user' AND (password='$pass_plain' OR password='$pass_md5')");
    if(mysqli_num_rows($res)>0) {
        $admin = mysqli_fetch_assoc($res);
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['admin_name'] = $admin['name'];
        redirect('dashboard.php');
    } else {
        $error = 'Invalid username or password!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:linear-gradient(135deg,#0d0d2b,#1a237e);">
<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
  <div class="card border-0 shadow-lg p-4" style="width:420px;border-radius:20px;">
    <div class="text-center mb-4">
      <div class="fs-1">🔐</div>
      <h4 class="fw-bold">Admin Panel</h4>
      <p class="text-muted small">Dhruvi Sports Management System</p>
    </div>
    <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Username</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input type="text" name="username" class="form-control" placeholder="admin" required>
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
      </div>
      <button class="btn btn-primary w-100 py-2 fw-bold">Login to Admin Panel</button>
    </form>
    <p class="text-center mt-3 small"><a href="../index.php" class="text-muted">← Back to Website</a></p>
    <div class="alert alert-info mt-3 small">
      <strong>Demo:</strong> Username: <code>admin</code> | Password: <code>admin123</code>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
