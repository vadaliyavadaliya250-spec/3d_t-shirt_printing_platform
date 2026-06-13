<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');

// Revenue last 6 months
$revenue_data = [];
$revenue_labels = [];
for($i=5; $i>=0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $label = date('M Y', strtotime("-$i months"));
    $r = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total_amount) as rev FROM ORDER_TABLE WHERE DATE_FORMAT(order_date,'%Y-%m')='$month' AND order_status!='Cancelled'"));
    $revenue_labels[] = $label;
    $revenue_data[]   = round($r['rev'] ?? 0, 2);
}

// Top 5 products
$top_products = mysqli_query($conn,"SELECT p.product_name, SUM(oi.quantity) as sold
  FROM ORDER_ITEM_TABLE oi JOIN PRODUCT_TABLE p ON oi.product_id=p.product_id
  GROUP BY oi.product_id ORDER BY sold DESC LIMIT 5");
$prod_names = []; $prod_sold = [];
while($tp = mysqli_fetch_assoc($top_products)) {
    $prod_names[] = $tp['product_name'];
    $prod_sold[]  = (int)$tp['sold'];
}

// Category breakdown
$cat_data = mysqli_query($conn,"SELECT c.category_name, COUNT(oi.order_item_id) as cnt
  FROM ORDER_ITEM_TABLE oi
  JOIN PRODUCT_TABLE p ON oi.product_id=p.product_id
  JOIN SUBCATEGORY_TABLE s ON p.subcategory_id=s.subcategory_id
  JOIN CATEGORY_TABLE c ON s.category_id=c.category_id
  GROUP BY c.category_id");
$cat_names=[]; $cat_counts=[];
while($cd = mysqli_fetch_assoc($cat_data)) { $cat_names[]=$cd['category_name']; $cat_counts[]=(int)$cd['cnt']; }

// Summary stats
$total_rev   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total_amount) as t FROM ORDER_TABLE WHERE order_status!='Cancelled'"))['t'] ?? 0;
$total_ord   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM ORDER_TABLE"))['c'];
$total_cust  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM CUSTOMER_TABLE"))['c'];
$total_tshirt= mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM T_SHIRT_PRINTING_TABLE"))['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>Reports – Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>
<div class="admin-content" style="margin-top:60px;">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-bar-chart"></i> Reports & Analytics</h4>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i> Print</button>
  </div>

  <!-- Summary Cards -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="stat-card p-4 text-center">
        <div class="fw-bold fs-2 text-success">₹<?php echo number_format($total_rev,0); ?></div>
        <div class="text-muted small">Total Revenue</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card p-4 text-center">
        <div class="fw-bold fs-2" style="color:#1a237e;"><?php echo $total_ord; ?></div>
        <div class="text-muted small">Total Orders</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card p-4 text-center">
        <div class="fw-bold fs-2 text-info"><?php echo $total_cust; ?></div>
        <div class="text-muted small">Customers</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card p-4 text-center">
        <div class="fw-bold fs-2" style="color:#7b1fa2;"><?php echo $total_tshirt; ?></div>
        <div class="text-muted small">T-Shirt Orders</div>
      </div>
    </div>
  </div>

  <!-- Charts Row 1 -->
  <div class="row g-4 mb-4">
    <div class="col-md-8">
      <div class="card border-0 shadow-sm p-4">
        <h6 class="fw-bold mb-3">Monthly Revenue (Last 6 Months)</h6>
        <canvas id="revenueChart" height="100"></canvas>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm p-4">
        <h6 class="fw-bold mb-3">Sales by Category</h6>
        <canvas id="categoryChart" height="200"></canvas>
      </div>
    </div>
  </div>

  <!-- Charts Row 2 -->
  <div class="row g-4 mb-4">
    <div class="col-md-6">
      <div class="card border-0 shadow-sm p-4">
        <h6 class="fw-bold mb-3">Top 5 Best-Selling Products</h6>
        <canvas id="topProductsChart" height="120"></canvas>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card border-0 shadow-sm p-4">
        <h6 class="fw-bold mb-3">Order Status Breakdown</h6>
        <canvas id="orderStatusChart" height="120"></canvas>
      </div>
    </div>
  </div>

  <!-- Detailed Table -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 fw-bold">Monthly Order Summary</div>
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead class="table-light"><tr><th>Month</th><th>Orders</th><th>Revenue</th><th>Avg Order Value</th></tr></thead>
        <tbody>
          <?php for($i=5; $i>=0; $i--):
            $month = date('Y-m', strtotime("-$i months"));
            $label = date('F Y', strtotime("-$i months"));
            $mo = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as cnt, SUM(total_amount) as rev FROM ORDER_TABLE WHERE DATE_FORMAT(order_date,'%Y-%m')='$month'"));
            $avg = $mo['cnt'] > 0 ? $mo['rev'] / $mo['cnt'] : 0;
          ?>
          <tr>
            <td><?php echo $label; ?></td>
            <td><?php echo $mo['cnt']; ?></td>
            <td class="fw-bold">₹<?php echo number_format($mo['rev'] ?? 0, 2); ?></td>
            <td>₹<?php echo number_format($avg, 2); ?></td>
          </tr>
          <?php endfor; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const colors = ['#1a237e','#1565c0','#0288d1','#00838f','#2e7d32','#f57f17'];

// Revenue Chart
new Chart(document.getElementById('revenueChart'), {
  type: 'bar',
  data: {
    labels: <?php echo json_encode($revenue_labels); ?>,
    datasets: [{
      label: 'Revenue (₹)',
      data: <?php echo json_encode($revenue_data); ?>,
      backgroundColor: colors,
      borderRadius: 8
    }]
  },
  options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

// Category Chart
new Chart(document.getElementById('categoryChart'), {
  type: 'pie',
  data: {
    labels: <?php echo json_encode($cat_names); ?>,
    datasets: [{ data: <?php echo json_encode($cat_counts); ?>, backgroundColor: colors }]
  },
  options: { plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } }
});

// Top Products Chart
new Chart(document.getElementById('topProductsChart'), {
  type: 'bar',
  data: {
    labels: <?php echo json_encode($prod_names); ?>,
    datasets: [{
      label: 'Units Sold',
      data: <?php echo json_encode($prod_sold); ?>,
      backgroundColor: '#1a237e',
      borderRadius: 6
    }]
  },
  options: { indexAxis: 'y', plugins: { legend: { display: false } } }
});

// Order Status Chart
<?php
$del2  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM ORDER_TABLE WHERE order_status='Delivered'"))['c'];
$pend2 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM ORDER_TABLE WHERE order_status='Pending'"))['c'];
$conf2 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM ORDER_TABLE WHERE order_status='Confirmed'"))['c'];
$canc2 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM ORDER_TABLE WHERE order_status='Cancelled'"))['c'];
?>
new Chart(document.getElementById('orderStatusChart'), {
  type: 'doughnut',
  data: {
    labels: ['Delivered','Pending','Confirmed','Cancelled'],
    datasets: [{ data: [<?php echo "$del2,$pend2,$conf2,$canc2"; ?>],
      backgroundColor: ['#4caf50','#ff9800','#2196f3','#f44336'] }]
  },
  options: { plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } }, cutout: '60%' }
});
</script>
</body>
</html>
