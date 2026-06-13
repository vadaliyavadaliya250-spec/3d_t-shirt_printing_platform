<?php
session_start();
include '../includes/config.php';
if(!isCustomerLoggedIn()) redirect('../login.php');
$cid = $_SESSION['customer_id'];
$success = '';

if($_SERVER['REQUEST_METHOD']==='POST') {
    $subject = sanitize($conn,$_POST['subject']);
    $message = sanitize($conn,$_POST['message']);
    $name    = sanitize($conn,$_POST['name']);
    $email   = sanitize($conn,$_POST['email']);
    $mobile  = sanitize($conn,$_POST['mobile']);
    mysqli_query($conn,"INSERT INTO COMPLAINT_TABLE (c_id,name,email,mobile,subject,message) VALUES ($cid,'$name','$email','$mobile','$subject','$message')");
    $success = 'Your complaint/feedback has been submitted. We will respond within 24 hours.';
}

$cust = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM CUSTOMER_TABLE WHERE c_id=$cid"));
$complaints = mysqli_query($conn,"SELECT * FROM COMPLAINT_TABLE WHERE c_id=$cid ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Complaints – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f8f9fa;">
<?php include 'dashboard_nav.php'; ?>
<div class="cust-content" style="margin-top:60px;">
  <h4 class="fw-bold mb-4"><i class="bi bi-chat-dots"></i> Complaints & Feedback</h4>
  <div class="row g-4">
    <div class="col-md-5">
      <div class="card border-0 shadow-sm p-4">
        <h6 class="fw-bold mb-3">Submit Complaint / Feedback</h6>
        <?php if($success): ?><div class="alert alert-success small"><?php echo $success; ?></div><?php endif; ?>
        <form method="POST">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Name</label>
            <input type="text" name="name" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cust['name']); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Email</label>
            <input type="email" name="email" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cust['email']); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Mobile</label>
            <input type="text" name="mobile" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cust['mobile_no']); ?>">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Subject</label>
            <select name="subject" class="form-select form-select-sm" required>
              <option value="">-- Select Subject --</option>
              <option>Order Issue</option>
              <option>Product Quality</option>
              <option>Delivery Problem</option>
              <option>Payment Issue</option>
              <option>T-Shirt Printing Issue</option>
              <option>General Feedback</option>
              <option>Other</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Message</label>
            <textarea name="message" class="form-control form-control-sm" rows="4" required></textarea>
          </div>
          <button class="btn btn-primary w-100">Submit</button>
        </form>
      </div>
    </div>
    <div class="col-md-7">
      <h6 class="fw-bold mb-3">My Complaints History</h6>
      <?php if(mysqli_num_rows($complaints)==0): ?>
      <div class="text-center py-5 text-muted">No complaints submitted yet.</div>
      <?php else: ?>
      <?php while($c = mysqli_fetch_assoc($complaints)): ?>
      <div class="card border-0 shadow-sm mb-3 p-3">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="fw-semibold"><?php echo htmlspecialchars($c['subject']); ?></span>
            <p class="text-muted small mb-1"><?php echo htmlspecialchars($c['message']); ?></p>
            <span class="text-muted" style="font-size:0.75rem;"><?php echo date('d M Y, h:i A', strtotime($c['created_at'])); ?></span>
          </div>
          <span class="badge <?php echo $c['status']=='Resolved'?'bg-success':($c['status']=='In Review'?'bg-info':'bg-warning text-dark'); ?>">
            <?php echo htmlspecialchars($c['status']); ?>
          </span>
        </div>
      </div>
      <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
