<?php
session_start();
include '../includes/config.php';

if(isset($_SESSION['emp_id'])) redirect('dashboard.php');

$error = '';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $user = sanitize($conn,$_POST['username']);
    $pass = sanitize($conn,$_POST['password']);
    $res  = mysqli_query($conn,"SELECT * FROM EMPLOYEE_TABLE WHERE username='$user' AND (password='$pass' OR password='".md5($pass)."')");
    if(mysqli_num_rows($res)>0) {
        $emp = mysqli_fetch_assoc($res);
        $_SESSION['emp_id']   = $emp['emp_id'];
        $_SESSION['emp_name'] = $emp['name'];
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
  <title>Employee Login – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:linear-gradient(135deg,#004d40,#00695c);">
<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
  <div class="card border-0 shadow-lg p-4" style="width:420px;border-radius:20px;">
    <div class="text-center mb-4">
      <div class="fs-1">🧑‍💼</div>
      <h4 class="fw-bold">Employee Portal</h4>
      <p class="text-muted small">Dhruvi Sports – Staff Login</p>
    </div>
    <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Username</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input type="text" name="username" class="form-control" placeholder="emp1" required>
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" class="form-control" placeholder="••••••" required>
        </div>
      </div>
      <button class="btn w-100 py-2 fw-bold text-white" style="background:#00695c;">Login</button>
    </form>
    <p class="text-center mt-3 small"><a href="../index.php" class="text-muted">← Back to Website</a></p>
    <div class="alert alert-info mt-3 small">
      <strong>Demo:</strong> Username: <code>emp1</code> | Password: <code>123</code>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
