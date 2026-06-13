<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_complaint'])) {
    $cid    = (int)$_POST['complaint_id'];
    $status = sanitize($conn,$_POST['status']);
    mysqli_query($conn,"UPDATE COMPLAINT_TABLE SET status='$status' WHERE complaint_id=$cid");
}

$complaints = mysqli_query($conn,"SELECT c.*,cu.name as cust_name FROM COMPLAINT_TABLE c
  LEFT JOIN CUSTOMER_TABLE cu ON c.c_id=cu.c_id ORDER BY c.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>Complaints – Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>
<div class="admin-content" style="margin-top:60px;">
  <h4 class="fw-bold mb-4"><i class="bi bi-chat-dots"></i> Complaints & Feedback</h4>
  <div class="row g-3 mb-4">
    <?php
    $pending  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM COMPLAINT_TABLE WHERE status='Pending'"))['c'];
    $review   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM COMPLAINT_TABLE WHERE status='In Review'"))['c'];
    $resolved = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM COMPLAINT_TABLE WHERE status='Resolved'"))['c'];
    ?>
    <div class="col-md-4"><div class="stat-card p-3 text-center"><div class="fs-3 text-warning">⏳</div><div class="fw-bold"><?php echo $pending; ?></div><div class="text-muted small">Pending</div></div></div>
    <div class="col-md-4"><div class="stat-card p-3 text-center"><div class="fs-3 text-info">🔍</div><div class="fw-bold"><?php echo $review; ?></div><div class="text-muted small">In Review</div></div></div>
    <div class="col-md-4"><div class="stat-card p-3 text-center"><div class="fs-3 text-success">✅</div><div class="fw-bold"><?php echo $resolved; ?></div><div class="text-muted small">Resolved</div></div></div>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead class="table-light">
          <tr><th>ID</th><th>Name</th><th>Contact</th><th>Subject</th><th>Message</th><th>Date</th><th>Status</th><th>Update</th></tr>
        </thead>
        <tbody>
          <?php while($c = mysqli_fetch_assoc($complaints)): ?>
          <tr>
            <td>#<?php echo $c['complaint_id']; ?></td>
            <td>
              <div><?php echo htmlspecialchars($c['name'] ?? $c['cust_name'] ?? 'N/A'); ?></div>
              <small class="text-muted"><?php echo htmlspecialchars($c['email'] ?? ''); ?></small>
            </td>
            <td><small><?php echo htmlspecialchars($c['mobile'] ?? ''); ?></small></td>
            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($c['subject'] ?? ''); ?></span></td>
            <td style="max-width:200px;"><small><?php echo htmlspecialchars(substr($c['message'],0,80)); ?>...</small></td>
            <td><small><?php echo date('d M Y',strtotime($c['created_at'])); ?></small></td>
            <td>
              <span class="badge <?php echo $c['status']=='Resolved'?'bg-success':($c['status']=='In Review'?'bg-info':'bg-warning text-dark'); ?>">
                <?php echo $c['status']; ?>
              </span>
            </td>
            <td>
              <form method="POST" class="d-flex gap-1">
                <input type="hidden" name="complaint_id" value="<?php echo $c['complaint_id']; ?>">
                <select name="status" class="form-select form-select-sm" style="width:110px;">
                  <option <?php echo $c['status']=='Pending'?'selected':''; ?>>Pending</option>
                  <option <?php echo $c['status']=='In Review'?'selected':''; ?>>In Review</option>
                  <option <?php echo $c['status']=='Resolved'?'selected':''; ?>>Resolved</option>
                </select>
                <button name="update_complaint" class="btn btn-sm btn-primary">Save</button>
              </form>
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
