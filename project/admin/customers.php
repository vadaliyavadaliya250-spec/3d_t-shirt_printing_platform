<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');

$search = '';
if(isset($_GET['search']) && !empty($_GET['search'])) {
    $search = sanitize($conn,$_GET['search']);
}
$where = $search ? "WHERE cu.name LIKE '%$search%' OR cu.email LIKE '%$search%' OR cu.mobile_no LIKE '%$search%'" : '';

$customers = mysqli_query($conn,"SELECT cu.*,ci.city_name,
  (SELECT COUNT(*) FROM ORDER_TABLE WHERE c_id=cu.c_id) as total_orders,
  (SELECT SUM(total_amount) FROM ORDER_TABLE WHERE c_id=cu.c_id) as total_spent
  FROM CUSTOMER_TABLE cu
  LEFT JOIN CITY_TABLE ci ON cu.city_id=ci.city_id
  $where ORDER BY cu.c_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>Customers – Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>
<div class="admin-content" style="margin-top:60px;">
  <h4 class="fw-bold mb-4">Registered Customers</h4>
  <form method="GET" class="d-flex gap-2 mb-4" style="max-width:400px;">
    <input type="text" name="search" class="form-control" placeholder="Search by name, email, mobile..." value="<?php echo htmlspecialchars($search); ?>">
    <button class="btn btn-primary px-3"><i class="bi bi-search"></i></button>
    <?php if($search): ?><a href="customers.php" class="btn btn-outline-secondary">Clear</a><?php endif; ?>
  </form>
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead class="table-light">
          <tr><th>#</th><th>Name</th><th>Email</th><th>Mobile</th><th>City</th><th>Orders</th><th>Spent</th><th>Joined</th></tr>
        </thead>
        <tbody>
          <?php while($c = mysqli_fetch_assoc($customers)): ?>
          <tr>
            <td><?php echo $c['c_id']; ?></td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:32px;height:32px;font-size:0.8rem;">
                  <?php echo strtoupper(substr($c['name'],0,1)); ?>
                </div>
                <?php echo htmlspecialchars($c['name']); ?>
              </div>
            </td>
            <td class="small"><?php echo htmlspecialchars($c['email']); ?></td>
            <td><?php echo htmlspecialchars($c['mobile_no']); ?></td>
            <td><?php echo htmlspecialchars($c['city_name']??'N/A'); ?></td>
            <td><span class="badge bg-primary"><?php echo $c['total_orders']; ?></span></td>
            <td class="fw-semibold">₹<?php echo number_format($c['total_spent']??0,2); ?></td>
            <td class="small text-muted"><?php echo date('d M Y',strtotime($c['created_at'])); ?></td>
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
