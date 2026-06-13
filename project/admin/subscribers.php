<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');

if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM SUBSCRIBER_TABLE WHERE subscriber_id=$id");
    redirect('subscribers.php');
}

$subs = mysqli_query($conn,"SELECT * FROM SUBSCRIBER_TABLE ORDER BY subscribed_at DESC");
$count = mysqli_num_rows($subs);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>Subscribers – Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>
<div class="admin-content" style="margin-top:60px;">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-bell"></i> Newsletter Subscribers</h4>
    <span class="badge bg-primary fs-6"><?php echo $count; ?> subscribers</span>
  </div>
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead class="table-light">
          <tr><th>#</th><th>Email Address</th><th>Subscribed On</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php while($s = mysqli_fetch_assoc($subs)): ?>
          <tr>
            <td><?php echo $s['subscriber_id']; ?></td>
            <td><?php echo htmlspecialchars($s['email']); ?></td>
            <td><?php echo date('d M Y, h:i A', strtotime($s['subscribed_at'])); ?></td>
            <td>
              <a href="subscribers.php?delete=<?php echo $s['subscriber_id']; ?>"
                 class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove subscriber?')">
                <i class="bi bi-trash"></i> Remove
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
