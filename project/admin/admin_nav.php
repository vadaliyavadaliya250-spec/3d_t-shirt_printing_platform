<?php
$current_page = basename($_SERVER['PHP_SELF']);
function adminNavLink($page, $icon, $label, $current) {
    $active = ($current == $page) ? 'active' : '';
    echo "<a class='nav-link $active' href='$page'><i class='bi bi-$icon me-2'></i>$label</a>";
}
?>
<nav class="navbar navbar-dark fixed-top" style="background:#1a237e;left:250px;right:0;z-index:99;">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold small">🏏 Dhruvi Sports – Admin</span>
    <div class="ms-auto d-flex align-items-center gap-3">
      <span class="text-white small"><i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
      <a href="../index.php" class="btn btn-outline-light btn-sm" target="_blank">View Site</a>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="admin-sidebar">
  <div class="text-center py-4 border-bottom border-white border-opacity-25 mb-2">
    <div class="fs-2">🏏</div>
    <div class="text-white fw-bold mt-1">Dhruvi Sports</div>
    <div class="text-white-50 small">Admin Panel</div>
  </div>  
  <nav class="nav flex-column px-1">
    <?php adminNavLink('dashboard.php','speedometer2','Dashboard',$current_page); ?>
    <?php adminNavLink('products.php','box','Products',$current_page); ?>
    <?php adminNavLink('categories.php','tags','Categories',$current_page); ?>
    <?php adminNavLink('orders.php','bag','Orders',$current_page); ?>
    <?php adminNavLink('customers.php','people','Customers',$current_page); ?>
    <?php adminNavLink('employees.php','person-badge','Employees',$current_page); ?>
    <?php adminNavLink('stock.php','graph-up','Stock',$current_page); ?>
    <?php adminNavLink('billing.php','receipt','Billing',$current_page); ?>
    <?php adminNavLink('tshirt.php','tshirt','T-Shirt Orders',$current_page); ?>
    <?php adminNavLink('complaints.php','chat-dots','Complaints',$current_page); ?>
    <?php adminNavLink('enquiries.php','envelope','Enquiries',$current_page); ?>
    <?php adminNavLink('reports.php','bar-chart','Reports',$current_page); ?>
    <hr style="border-color:rgba(255,255,255,0.2);">
    <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
  </nav>
</div>
