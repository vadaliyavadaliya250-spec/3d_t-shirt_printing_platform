<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');

if(isset($_GET['update']) && isset($_GET['id'])) {
    $id     = (int)$_GET['id'];
    $status = sanitize($conn,$_GET['status'] ?? 'Seen');
    mysqli_query($conn,"UPDATE ENQUIRY_TABLE SET status='$status' WHERE enquiry_id=$id");
    redirect('enquiries.php');
}

$enquiries = mysqli_query($conn,"SELECT * FROM ENQUIRY_TABLE ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>Enquiries – Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>
<div class="admin-content" style="margin-top:60px;">
  <h4 class="fw-bold mb-4"><i class="bi bi-envelope"></i> Contact Enquiries</h4>
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead class="table-light">
          <tr><th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>Message</th><th>Date</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php while($e = mysqli_fetch_assoc($enquiries)): ?>
          <tr <?php echo $e['status']=='New'?'class="table-warning"':''; ?>>
            <td>#<?php echo $e['enquiry_id']; ?></td>
            <td><?php echo htmlspecialchars($e['name']); ?></td>
            <td><small><?php echo htmlspecialchars($e['email']); ?></small></td>
            <td><?php echo htmlspecialchars($e['mobile']??''); ?></td>
            <td style="max-width:220px;"><small><?php echo htmlspecialchars(substr($e['message'],0,80)); ?>...</small></td>
            <td><small><?php echo date('d M Y',strtotime($e['created_at'])); ?></small></td>
            <td>
              <span class="badge <?php echo $e['status']=='New'?'bg-warning text-dark':($e['status']=='Replied'?'bg-success':'bg-secondary'); ?>">
                <?php echo $e['status']; ?>
              </span>
            </td>
            <td class="d-flex gap-1">
              <?php if($e['status']=='New'): ?>
              <a href="enquiries.php?update=1&id=<?php echo $e['enquiry_id']; ?>&status=Seen" class="btn btn-sm btn-outline-info">Mark Seen</a>
              <?php endif; ?>
              <a href="enquiries.php?update=1&id=<?php echo $e['enquiry_id']; ?>&status=Replied" class="btn btn-sm btn-outline-success">Replied</a>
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
