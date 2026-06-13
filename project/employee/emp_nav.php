<?php
$cp = basename($_SERVER['PHP_SELF']);
function empLink($page,$icon,$label,$cp){
    $a = $cp===$page ? 'active' : '';
    echo "<a class='nav-link $a' href='$page'><i class='bi bi-$icon me-2'></i>$label</a>";
}
?>
<nav class="navbar navbar-dark fixed-top" style="background:#00695c;left:220px;right:0;z-index:99;">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold small">🧑‍💼 Employee Portal – Dhruvi Sports</span>
    <div class="ms-auto d-flex align-items-center gap-3">
      <span class="text-white small"><i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($_SESSION['emp_name'] ?? 'Employee'); ?></span>
      <a href="logout.php" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
    </div>
  </div>
</nav>

<div style="width:220px;min-height:100vh;background:linear-gradient(180deg,#004d40,#00695c);position:fixed;left:0;top:0;bottom:0;overflow-y:auto;z-index:100;">
  <div class="text-center py-4 border-bottom border-white border-opacity-25 mb-2">
    <div style="width:56px;height:56px;background:rgba(255,255,255,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.6rem;font-weight:800;color:#fff;margin:0 auto 8px;">
      <?php echo strtoupper(substr($_SESSION['emp_name'] ?? 'E', 0, 1)); ?>
    </div>
    <div class="text-white fw-bold small"><?php echo htmlspecialchars($_SESSION['emp_name'] ?? 'Employee'); ?></div>
    <div class="text-white-50" style="font-size:0.72rem;">Dhruvi Sports</div>
  </div>
  <nav class="nav flex-column px-2">
    <?php empLink('dashboard.php',  'speedometer2', 'Dashboard',  $cp); ?>
    <?php empLink('my_orders.php',  'bag-check',    'My Orders',  $cp); ?>
    <?php empLink('deliveries.php', 'truck',        'Deliveries', $cp); ?>
    <?php empLink('profile.php',    'person-circle','My Profile', $cp); ?>
    <hr style="border-color:rgba(255,255,255,0.2);margin:12px 8px;">
    <a class="nav-link text-danger fw-semibold" href="logout.php">
      <i class="bi bi-box-arrow-right me-2"></i>Logout
    </a>
  </nav>
</div>