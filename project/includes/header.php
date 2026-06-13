<!-- Header for customer-facing pages -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background:linear-gradient(135deg,#1a237e,#0d47a1);">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="index.php">
      <img src="assets/images/logo.png" alt="" width="36" class="me-2" onerror="this.style.display='none'">
      🏏 Dhruvi Sports
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-center gap-1">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="tshirt_printing.php">T-Shirt Print</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <?php if(isCustomerLoggedIn()): ?>
        <li class="nav-item"><a class="nav-link" href="customer/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="customer/cart.php"><i class="bi bi-cart3"></i> Cart</a></li>
        <li class="nav-item"><a class="nav-link" href="customer/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        <?php else: ?>
        <li class="nav-item"><a class="btn btn-outline-light btn-sm px-3" href="login.php">Login</a></li>
        <li class="nav-item"><a class="btn btn-warning btn-sm px-3 ms-1" href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div style="margin-top:70px;"></div>
