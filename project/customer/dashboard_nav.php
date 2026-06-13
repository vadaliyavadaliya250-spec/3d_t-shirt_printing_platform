<?php
// This file is included by customer panel pages
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background:linear-gradient(135deg,#1a237e,#0d47a1);margin-left:220px;">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">🏏 Customer Portal</span>
    <div class="ms-auto d-flex align-items-center gap-3">
      <span class="text-white small">👋 <?php echo htmlspecialchars($_SESSION['customer_name'] ?? ''); ?></span>
      <a href="../index.php" class="btn btn-outline-light btn-sm">🏠 Home</a>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="cust-sidebar pt-5">
  <div class="text-center py-3 border-bottom mb-2">
    <div class="rounded-circle bg-primary text-white mx-auto d-flex align-items-center justify-content-center fw-bold fs-4" style="width:50px;height:50px;">
      <?php echo strtoupper(substr($_SESSION['customer_name'] ?? 'U', 0, 1)); ?>
    </div>
    <div class="mt-2 small fw-semibold"><?php echo htmlspecialchars($_SESSION['customer_name'] ?? ''); ?></div>
  </div>
  <nav class="nav flex-column px-2">
    <a class="nav-link <?php echo $current_page=='dashboard.php'?'active':''; ?>" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a class="nav-link <?php echo $current_page=='orders.php'?'active':''; ?>" href="orders.php"><i class="bi bi-bag me-2"></i>My Orders</a>
    <a class="nav-link <?php echo $current_page=='cart.php'?'active':''; ?>" href="cart.php"><i class="bi bi-cart3 me-2"></i>Cart</a>
    <a class="nav-link <?php echo $current_page=='wishlist.php'?'active':''; ?>" href="wishlist.php"><i class="bi bi-heart me-2"></i>Wishlist</a>
    <a class="nav-link <?php echo $current_page=='tshirt_orders.php'?'active':''; ?>" href="tshirt_orders.php"><i class="bi bi-tshirt me-2"></i>T-Shirt Orders</a>
    <a class="nav-link <?php echo $current_page=='complaints.php'?'active':''; ?>" href="complaints.php"><i class="bi bi-chat-dots me-2"></i>Complaints</a>
    <a class="nav-link <?php echo $current_page=='profile.php'?'active':''; ?>" href="profile.php"><i class="bi bi-person me-2"></i>Profile</a>
    <hr>
    <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
  </nav>
</div>
