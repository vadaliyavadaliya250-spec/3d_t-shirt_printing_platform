<?php
session_start();
include '../includes/config.php';
if(!isset($_SESSION['emp_id'])) redirect('login.php');

$orders = mysqli_query($conn,"SELECT o.*,cu.name as cname,e.name as emp_name,p.payment_status,d.delivery_status
  FROM ORDER_TABLE o
  LEFT JOIN CUSTOMER_TABLE cu ON o.c_id=cu.c_id
  LEFT JOIN EMPLOYEE_TABLE e ON o.emp_id=e.emp_id
  LEFT JOIN PAYMENT_TABLE p ON o.order_id=p.order_id
  LEFT JOIN DELIVERY_TABLE d ON o.order_id=d.order_id
  ORDER BY o.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>All Orders – Employee</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'emp_nav.php'; ?>
<div style="margin-left:230px;padding:25px;margin-top:60px;">
  <h4 class="fw-bold mb-4"><i class="bi bi-list-ul"></i> All Orders (View Only)</h4>
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead class="table-light">
          <tr><th>Order ID</th><th>Customer</th><th>Type</th><th>Employee</th><th>Date</th><th>Amount</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php while($o = mysqli_fetch_assoc($orders)):
            $cname = $o['cname'] ?: ($o['customer_name'] ?: 'Walk-in');
          ?>
          <tr>
            <td><strong>#<?php echo $o['order_id']; ?></strong></td>
            <td><?php echo htmlspecialchars($cname); ?></td>
            <td><span class="badge <?php echo $o['order_type']=='COD'?'bg-info text-dark':'bg-primary'; ?>"><?php echo $o['order_type']; ?></span></td>
            <td><?php echo $o['emp_name'] ? htmlspecialchars($o['emp_name']) : '<span class="text-muted small">Online</span>'; ?></td>
            <td><?php echo date('d M Y', strtotime($o['order_date'])); ?></td>
            <td class="fw-bold">₹<?php echo number_format($o['total_amount'],2); ?></td>
            <td>
              <span class="badge <?php echo $o['order_status']=='Delivered'?'bg-success':($o['order_status']=='Pending'?'bg-warning text-dark':'bg-info'); ?>">
                <?php echo $o['order_status']; ?>
              </span>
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
