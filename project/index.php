<?php
session_start();
include 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dhruvi Sports – Home</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<!-- HERO -->
<section class="hero-section text-white text-center d-flex align-items-center" style="min-height:85vh;background:linear-gradient(135deg,#1a237e 0%,#0d47a1 50%,#01579b 100%);position:relative;overflow:hidden;">
  <div class="container position-relative z-1">
    <span class="badge bg-warning text-dark fs-6 mb-3">🏆 Ahmedabad's Favourite Sports Store</span>
    <h1 class="display-3 fw-bold mb-3">Dhruvi Sports</h1>
    <p class="lead mb-4 opacity-75">Cricket Bats · Footballs · Gym Equipment · Custom T-Shirt Printing</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="products.php" class="btn btn-warning btn-lg px-5 fw-bold">Shop Now</a>
      <a href="tshirt_printing.php" class="btn btn-outline-light btn-lg px-5">Custom T-Shirt</a>
    </div>
  </div>
  <div style="position:absolute;bottom:0;left:0;right:0;height:80px;background:linear-gradient(transparent,#f8f9fa);"></div>
</section>

<!-- CATEGORIES -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center fw-bold mb-1">Shop by Category</h2>
    <p class="text-center text-muted mb-4">Everything you need for your sport</p>
    <div class="row g-4">
      <?php
      $cats = mysqli_query($conn, "SELECT * FROM CATEGORY_TABLE");
      $icons = ['🏏','⚽','🏋️','👟','👕'];
      $colors = ['primary','success','danger','warning','info'];
      $i = 0;
      while($cat = mysqli_fetch_assoc($cats)):
      ?>
      <div class="col-6 col-md-4 col-lg-2">
        <a href="products.php?category=<?php echo $cat['category_id']; ?>" class="text-decoration-none">
          <div class="card border-0 shadow-sm text-center py-4 h-100 hover-card">
            <div class="fs-1"><?php echo $icons[$i % count($icons)]; ?></div>
            <div class="card-body py-2">
              <p class="fw-semibold mb-0 small"><?php echo htmlspecialchars($cat['category_name']); ?></p>
            </div>
          </div>
        </a>
      </div>
      <?php $i++; endwhile; ?>
    </div>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="py-5">
  <div class="container">
    <h2 class="text-center fw-bold mb-1">Featured Products</h2>
    <p class="text-center text-muted mb-4">Top picks from our collection</p>
    <div class="row g-4">
      <?php
      $prods = mysqli_query($conn, "SELECT p.*, s.subcategory_name, c.category_name FROM PRODUCT_TABLE p
        JOIN SUBCATEGORY_TABLE s ON p.subcategory_id=s.subcategory_id
        JOIN CATEGORY_TABLE c ON s.category_id=c.category_id
        WHERE p.stock > 0 LIMIT 8");
      $emojis = ['🏏','👟','⛑️','⚽','🏋️','🦺','👢','🎽'];
      $ei=0;
      while($p = mysqli_fetch_assoc($prods)):
      ?>
      <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100 product-card">
          <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height:160px;font-size:4rem;">
            <?php echo $emojis[$ei % count($emojis)]; ?>
          </div>
          <div class="card-body d-flex flex-column">
            <span class="badge bg-primary-subtle text-primary mb-2 small"><?php echo htmlspecialchars($p['category_name']); ?></span>
            <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($p['product_name']); ?></h6>
            <p class="text-muted small flex-grow-1"><?php echo htmlspecialchars(substr($p['description'],0,60)); ?>...</p>
            <div class="d-flex align-items-center justify-content-between mt-2">
              <span class="fw-bold text-primary fs-5">₹<?php echo number_format($p['price'],2); ?></span>
              <span class="small text-success"><i class="bi bi-check-circle"></i> In Stock</span>
            </div>
            <div class="d-flex gap-2 mt-3">
              <a href="product_detail.php?id=<?php echo $p['product_id']; ?>" class="btn btn-outline-primary btn-sm flex-grow-1">View</a>
              <a href="customer/add_to_cart.php?id=<?php echo $p['product_id']; ?>" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-cart-plus"></i></a>
            </div>
          </div>
        </div>
      </div>
      <?php $ei++; endwhile; ?>
    </div>
    <div class="text-center mt-4">
      <a href="products.php" class="btn btn-outline-primary btn-lg px-5">View All Products</a>
    </div>
  </div>
</section>

<!-- WHY US -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center fw-bold mb-4">Why Choose Dhruvi Sports?</h2>
    <div class="row g-4 text-center">
      <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 p-4">
          <div class="fs-2 mb-3">🏆</div>
          <h6 class="fw-bold">Quality Products</h6>
          <p class="text-muted small">Premium sports equipment from trusted brands</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 p-4">
          <div class="fs-2 mb-3">🚀</div>
          <h6 class="fw-bold">Fast Delivery</h6>
          <p class="text-muted small">Quick delivery across Ahmedabad and nearby cities</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 p-4">
          <div class="fs-2 mb-3">👕</div>
          <h6 class="fw-bold">Custom Printing</h6>
          <p class="text-muted small">Personalised T-shirt printing for teams and clubs</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 p-4">
          <div class="fs-2 mb-3">💬</div>
          <h6 class="fw-bold">24/7 Support</h6>
          <p class="text-muted small">Always available to help you with your queries</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- NEWSLETTER -->
<section class="py-5" style="background:linear-gradient(135deg,#1a237e,#0d47a1);">
  <div class="container text-center text-white">
    <h3 class="fw-bold mb-2">Stay Updated!</h3>
    <p class="opacity-75 mb-4">Subscribe for offers, new arrivals, and sports tips</p>
    <form method="POST" action="subscribe.php" class="d-flex justify-content-center gap-2 flex-wrap">
      <input type="email" name="email" class="form-control w-auto" placeholder="Your email address" required>
      <button class="btn btn-warning fw-bold px-4">Subscribe</button>
    </form>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
