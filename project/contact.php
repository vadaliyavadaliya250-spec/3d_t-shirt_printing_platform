<?php
session_start();
include 'includes/config.php';

$success = '';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $name    = sanitize($conn, $_POST['name']);
    $email   = sanitize($conn, $_POST['email']);
    $mobile  = sanitize($conn, $_POST['mobile']);
    $subject = sanitize($conn, $_POST['subject']);
    $message = sanitize($conn, $_POST['message']);
    $cid = isCustomerLoggedIn() ? $_SESSION['customer_id'] : 'NULL';
    mysqli_query($conn, "INSERT INTO ENQUIRY_TABLE (name,email,mobile,message) VALUES ('$name','$email','$mobile','$subject: $message')");
    $success = 'Your message has been sent! We will get back to you soon.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<section class="py-5 text-white text-center" style="background:linear-gradient(135deg,#1a237e,#0d47a1);">
  <h1 class="fw-bold">Contact Us</h1>
  <p class="opacity-75">We'd love to hear from you!</p>
</section>

<div class="container py-5">
  <div class="row g-5">
    <div class="col-md-5">
      <h4 class="fw-bold mb-4">Get in Touch</h4>
      <div class="d-flex gap-3 mb-4">
        <div class="stat-icon bg-primary-subtle"><i class="bi bi-geo-alt text-primary fs-5"></i></div>
        <div>
          <h6 class="fw-bold">Location</h6>
          <p class="text-muted small mb-0">Near Post Office, Lala Complex, Bareja, Ahmedabad</p>
        </div>
      </div>
      <div class="d-flex gap-3 mb-4">
        <div class="stat-icon bg-success bg-opacity-10"><i class="bi bi-telephone text-success fs-5"></i></div>
        <div>
          <h6 class="fw-bold">Phone</h6>
          <p class="text-muted small mb-0">+91 9313497297</p>
        </div>
      </div>
      <div class="d-flex gap-3 mb-4">
        <div class="stat-icon bg-warning bg-opacity-10"><i class="bi bi-envelope text-warning fs-5"></i></div>
        <div>
          <h6 class="fw-bold">Email</h6>
          <p class="text-muted small mb-0">admin@dhruviaports.com</p>
        </div>
      </div>
      <div class="d-flex gap-3">
        <div class="stat-icon bg-info bg-opacity-10"><i class="bi bi-clock text-info fs-5"></i></div>
        <div>
          <h6 class="fw-bold">Hours</h6>
          <p class="text-muted small mb-0">Mon–Sat: 9 AM – 8 PM<br>Sunday: 10 AM – 6 PM</p>
        </div>
      </div>
    </div>
    <div class="col-md-7">
      <div class="card border-0 shadow-sm p-4">
        <h5 class="fw-bold mb-4">Send a Message</h5>
        <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
        <form method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Full Name</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Mobile</label>
              <input type="text" name="mobile" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Subject</label>
              <input type="text" name="subject" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Message</label>
              <textarea name="message" class="form-control" rows="5" required></textarea>
            </div>
            <div class="col-12">
              <button class="btn btn-primary px-5 py-2">Send Message <i class="bi bi-send"></i></button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
