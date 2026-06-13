<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');

$total_orders    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM ORDER_TABLE"))['c'];
$total_customers = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM CUSTOMER_TABLE"))['c'];
$total_products  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM PRODUCT_TABLE"))['c'];
$total_revenue   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total_amount) as r FROM ORDER_TABLE WHERE order_status!='Cancelled'"))['r'] ?? 0;
$pending_orders  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM ORDER_TABLE WHERE order_status='Pending'"))['c'];
$low_stock       = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM PRODUCT_TABLE WHERE stock < 10"))['c'];
$new_complaints  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM COMPLAINT_TABLE WHERE status='Pending'"))['c'];
$tshirt_orders   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM T_SHIRT_PRINTING_TABLE WHERE status='Pending'"))['c'];

$recent_orders = mysqli_query($conn,"SELECT o.*, cu.name FROM ORDER_TABLE o JOIN CUSTOMER_TABLE cu ON o.c_id=cu.c_id ORDER BY o.order_date DESC LIMIT 8");
$low_stock_prods = mysqli_query($conn,"SELECT p.*,s.subcategory_name FROM PRODUCT_TABLE p JOIN SUBCATEGORY_TABLE s ON p.subcategory_id=s.subcategory_id WHERE p.stock < 10 ORDER BY p.stock ASC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>

<div class="admin-content" style="margin-top:60px;">
  <h4 class="fw-bold mb-1">Dashboard Overview</h4>
  <p class="text-muted mb-4">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</p>

  <!-- Stats Row 1 -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="stat-card p-4">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#e8eaf6;"><i class="bi bi-bag fs-4" style="color:#1a237e;"></i></div>
          <div><div class="fw-bold fs-3"><?php echo $total_orders; ?></div><div class="text-muted small">Total Orders</div></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card p-4">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#e8f5e9;"><i class="bi bi-people fs-4 text-success"></i></div>
          <div><div class="fw-bold fs-3"><?php echo $total_customers; ?></div><div class="text-muted small">Customers</div></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card p-4">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#fff8e1;"><i class="bi bi-box fs-4 text-warning"></i></div>
          <div><div class="fw-bold fs-3"><?php echo $total_products; ?></div><div class="text-muted small">Products</div></div>
        </div>
      </div>
    </div>
    <!-- <div class="col-6 col-md-3">
      <div class="stat-card p-4">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#fce4ec;"><i class="bi bi-currency-rupee fs-4 text-danger"></i></div>
          <div><div class="fw-bold fs-3">₹<?php echo number_format($total_revenue,0); ?></div><div class="text-muted small">Revenue</div></div>
        </div>
      </div>
    </div> -->
  </div>

  <!-- Stats Row 2 -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm p-3 text-center">
        <div class="fs-2 text-warning">⏳</div>
        <div class="fw-bold fs-4"><?php echo $pending_orders; ?></div>
        <div class="text-muted small">Pending Orders</div>
        <a href="orders.php?status=Pending" class="btn btn-sm btn-outline-warning mt-2">View</a>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm p-3 text-center">
        <div class="fs-2 text-danger">📦</div>
        <div class="fw-bold fs-4"><?php echo $low_stock; ?></div>
        <div class="text-muted small">Low Stock Items</div>
        <a href="stock.php" class="btn btn-sm btn-outline-danger mt-2">View</a>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm p-3 text-center">
        <div class="fs-2 text-info">💬</div>
        <div class="fw-bold fs-4"><?php echo $new_complaints; ?></div>
        <div class="text-muted small">New Complaints</div>
        <a href="complaints.php" class="btn btn-sm btn-outline-info mt-2">View</a>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm p-3 text-center">
        <div class="fs-2" style="color:#7b1fa2;">👕</div>
        <div class="fw-bold fs-4"><?php echo $tshirt_orders; ?></div>
        <div class="text-muted small">T-Shirt Pending</div>
        <a href="tshirt.php" class="btn btn-sm btn-outline-secondary mt-2">View</a>
      </div>
    </div>
  </div>

  <!-- Charts + Tables -->
  <div class="row g-4">
    <div class="col-md-8">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between">
          <h6 class="fw-bold mb-0">Recent Orders</h6>
          <a href="orders.php" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card-body p-0">
          <table class="table mb-0">
            <thead class="table-light">
              <tr><th>ID</th><th>Customer</th><th>Date</th><th>Amount</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
              <?php while($o = mysqli_fetch_assoc($recent_orders)): ?>
              <tr>
                <td><strong>#<?php echo $o['order_id']; ?></strong></td>
                <td><?php echo htmlspecialchars($o['name']); ?></td>
                <td><?php echo date('d M Y', strtotime($o['order_date'])); ?></td>
                <td>₹<?php echo number_format($o['total_amount'],2); ?></td>
                <td>
                  <span class="badge <?php echo $o['order_status']=='Delivered'?'bg-success':($o['order_status']=='Pending'?'bg-warning text-dark':'bg-info'); ?>">
                    <?php echo $o['order_status']; ?>
                  </span>
                </td>
                <td>
                  <a href="order_detail.php?id=<?php echo $o['order_id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 py-3">
          <h6 class="fw-bold mb-0 text-danger">⚠️ Low Stock Alert</h6>
        </div>
        <div class="card-body p-0">
          <table class="table table-sm mb-0">
            <thead class="table-light"><tr><th>Product</th><th>Stock</th></tr></thead>
            <tbody>
              <?php while($p = mysqli_fetch_assoc($low_stock_prods)): ?>
              <tr>
                <td class="small"><?php echo htmlspecialchars($p['product_name']); ?></td>
                <td><span class="badge <?php echo $p['stock']==0?'bg-danger':'bg-warning text-dark'; ?>"><?php echo $p['stock']; ?></span></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
      <!-- Mini Chart -->
      <div class="card border-0 shadow-sm p-3">
        <h6 class="fw-bold mb-3">Order Status</h6>
        <canvas id="orderChart" height="180"></canvas>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
<?php
$delivered = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM ORDER_TABLE WHERE order_status='Delivered'"))['c'];
$pending2  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM ORDER_TABLE WHERE order_status='Pending'"))['c'];
$confirmed = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM ORDER_TABLE WHERE order_status='Confirmed'"))['c'];
?>
const ctx = document.getElementById('orderChart').getContext('2d');
new Chart(ctx, {
  type: 'doughnut',
  data: {
    labels: ['Delivered','Pending','Confirmed'],
    datasets: [{ data: [<?php echo $delivered?>,<?php echo $pending2?>,<?php echo $confirmed?>], backgroundColor:['#4caf50','#ff9800','#2196f3'] }]
  },
  options: { plugins: { legend: { position:'bottom', labels:{ font:{size:11} } } }, cutout:'65%' }
});
</script>
</body>
</html>
