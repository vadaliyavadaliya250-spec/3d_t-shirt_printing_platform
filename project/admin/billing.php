<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');

$payments = mysqli_query($conn,"SELECT p.*,o.order_date,o.order_status,cu.name,cu.email
  FROM PAYMENT_TABLE p
  JOIN ORDER_TABLE o ON p.order_id=o.order_id
  JOIN CUSTOMER_TABLE cu ON o.c_id=cu.c_id
  ORDER BY p.payment_date DESC");

$total_paid    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(amount) as t FROM PAYMENT_TABLE WHERE payment_status='Paid'"))['t'] ?? 0;
$total_pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(amount) as t FROM PAYMENT_TABLE WHERE payment_status='Pending'"))['t'] ?? 0;
$upi_count     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM PAYMENT_TABLE WHERE payment_type='UPI'"))['c'];
$cod_count     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM PAYMENT_TABLE WHERE payment_type='COD'"))['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>Billing – Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>
<div class="admin-content" style="margin-top:60px;">
  <h4 class="fw-bold mb-4">Billing & Invoices</h4>

  <div class="row g-3 mb-4">
    <div class="col-md-3">
      <div class="stat-card p-4">
        <div class="text-success fw-bold fs-3">₹<?php echo number_format($total_paid,2); ?></div>
        <div class="text-muted small">Total Collected</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card p-4">
        <div class="text-warning fw-bold fs-3">₹<?php echo number_format($total_pending,2); ?></div>
        <div class="text-muted small">Pending Amount</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card p-4">
        <div class="text-info fw-bold fs-3"><?php echo $upi_count; ?></div>
        <div class="text-muted small">UPI Payments</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card p-4">
        <div class="fw-bold fs-3"><?php echo $cod_count; ?></div>
        <div class="text-muted small">COD Orders</div>
      </div>
    </div>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 fw-bold">All Payments</div>
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead class="table-light">
          <tr><th>Payment ID</th><th>Order ID</th><th>Customer</th><th>Date</th><th>Amount</th><th>Method</th><th>Status</th><th>Invoice</th></tr>
        </thead>
        <tbody>
          <?php while($p = mysqli_fetch_assoc($payments)): ?>
          <tr>
            <td>#<?php echo $p['payment_id']; ?></td>
            <td><a href="order_detail.php?id=<?php echo $p['order_id']; ?>">#<?php echo $p['order_id']; ?></a></td>
            <td>
              <div><?php echo htmlspecialchars($p['name']); ?></div>
              <small class="text-muted"><?php echo htmlspecialchars($p['email']); ?></small>
            </td>
            <td><?php echo date('d M Y',strtotime($p['payment_date'])); ?></td>
            <td class="fw-bold">₹<?php echo number_format($p['amount'],2); ?></td>
            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($p['payment_type']); ?></span></td>
            <td>
              <span class="badge <?php echo $p['payment_status']=='Paid'?'bg-success':'bg-warning text-dark'; ?>">
                <?php echo $p['payment_status']; ?>
              </span>
            </td>
            <td>
              <a href="invoice.php?order_id=<?php echo $p['order_id']; ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                <i class="bi bi-file-earmark-pdf"></i> Invoice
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
