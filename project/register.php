<?php
session_start();
include 'includes/config.php';

if(isCustomerLoggedIn()) redirect('customer/dashboard.php');

$error = ''; $success = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($conn, $_POST['name']);
    $email    = sanitize($conn, $_POST['email']);
    $password = md5(sanitize($conn, $_POST['password']));
    $mobile   = sanitize($conn, $_POST['mobile_no']);
    $city_id  = sanitize($conn, $_POST['city_id']);

    $check = mysqli_query($conn, "SELECT c_id FROM CUSTOMER_TABLE WHERE email='$email'");
    if(mysqli_num_rows($check) > 0) {
        $error = 'Email already registered!';
    } else {
        $ins = mysqli_query($conn, "INSERT INTO CUSTOMER_TABLE (name,email,password,mobile_no,city_id)
               VALUES ('$name','$email','$password','$mobile','$city_id')");
        if($ins) {
            $success = 'Registration successful! Please login.';
        } else {
            $error = 'Something went wrong. Try again.';
        }
    }
}
$cities = mysqli_query($conn, "SELECT * FROM CITY_TABLE");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="background:linear-gradient(135deg,#e8eaf6,#bbdefb);">
<?php include 'includes/header.php'; ?>

<div class="container">
  <div class="card auth-card p-4" style="max-width:520px;">
    <div class="text-center mb-4">
      <div class="fs-1">🏏</div>
      <h3 class="fw-bold">Create Account</h3>
      <p class="text-muted small">Join Dhruvi Sports today</p>
    </div>
    <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?> <a href="login.php">Login →</a></div><?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Full Name</label>
        <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="Enter email" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required minlength="6">
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Mobile Number</label>
        <input type="text" name="mobile_no" class="form-control" placeholder="+91 XXXXXXXXXX" required>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">City</label>
        <select name="city_id" class="form-select" required>
          <option value="">-- Select City --</option>
          <?php while($c = mysqli_fetch_assoc($cities)): ?>
          <option value="<?php echo $c['city_id']; ?>"><?php echo htmlspecialchars($c['city_name']); ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Register</button>
    </form>
    <p class="text-center mt-3 small">Already have an account? <a href="login.php">Login here</a></p>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
