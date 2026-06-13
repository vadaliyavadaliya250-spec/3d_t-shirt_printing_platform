<?php
session_start();
include 'includes/config.php';

$where = "WHERE p.stock > 0";
if(isset($_GET['category']) && is_numeric($_GET['category'])) {
    $cat_id = (int)$_GET['category'];
    $where .= " AND s.category_id = $cat_id";
}
if(isset($_GET['search']) && !empty($_GET['search'])) {
    $search = sanitize($conn, $_GET['search']);
    $where .= " AND (p.product_name LIKE '%$search%' OR p.description LIKE '%$search%')";
}

$sort = "ORDER BY p.created_at DESC";
if(isset($_GET['sort'])) {
    if($_GET['sort'] == 'price_asc') $sort = "ORDER BY p.price ASC";
    if($_GET['sort'] == 'price_desc') $sort = "ORDER BY p.price DESC";
}

$prods = mysqli_query($conn, "SELECT p.*, s.subcategory_name, c.category_name, c.category_id
  FROM PRODUCT_TABLE p
  JOIN SUBCATEGORY_TABLE s ON p.subcategory_id=s.subcategory_id
  JOIN CATEGORY_TABLE c ON s.category_id=c.category_id
  $where $sort");

$cats = mysqli_query($conn, "SELECT * FROM CATEGORY_TABLE");
$emojis = ['🏏','👟','⛑️','⚽','🏋️','🦺','👢','🎽','🏐','⚾'];
$ei=0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container py-4">
  <div class="row">
    <!-- Sidebar Filter -->
    <div class="col-md-3">
      <div class="card border-0 shadow-sm p-3 mb-3">
        <h6 class="fw-bold mb-3"><i class="bi bi-funnel"></i> Categories</h6>
        <a href="products.php" class="btn btn-outline-primary btn-sm mb-2 w-100 text-start">All Products</a>
        <?php while($c = mysqli_fetch_assoc($cats)): ?>
        <a href="products.php?category=<?php echo $c['category_id']; ?>"
           class="btn btn-outline-secondary btn-sm mb-2 w-100 text-start <?php echo (isset($_GET['category']) && $_GET['category']==$c['category_id']) ? 'active' : ''; ?>">
          <?php echo htmlspecialchars($c['category_name']); ?>
        </a>
        <?php endwhile; ?>
      </div>
    </div>
    <!-- Products -->
    <div class="col-md-9">
      <!-- Search & Sort -->
      <div class="d-flex gap-2 mb-4 flex-wrap align-items-center">
        <form method="GET" class="d-flex gap-2 flex-grow-1">
          <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
          <?php if(isset($_GET['category'])): ?><input type="hidden" name="category" value="<?php echo $_GET['category']; ?>"><?php endif; ?>
          <button class="btn btn-primary px-3"><i class="bi bi-search"></i></button>
        </form>
        <select class="form-select" style="max-width:180px;" onchange="window.location=this.value">
          <option value="products.php">Sort By</option>
          <option value="products.php?sort=price_asc">Price: Low to High</option>
          <option value="products.php?sort=price_desc">Price: High to Low</option>
        </select>
      </div>

      <div class="row g-4">
        <?php if(mysqli_num_rows($prods) === 0): ?>
          <div class="col-12 text-center py-5">
            <div class="fs-1">😕</div>
            <h5>No products found</h5>
            <a href="products.php" class="btn btn-primary mt-2">View All</a>
          </div>
        <?php endif; ?>
        <?php while($p = mysqli_fetch_assoc($prods)): ?>
        <div class="col-sm-6 col-lg-4">
          <div class="card border-0 shadow-sm h-100 product-card">
            <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height:140px;font-size:3.5rem;">
              <?php echo $emojis[$ei % count($emojis)]; ?>
            </div>
            <div class="card-body d-flex flex-column">
              <span class="badge bg-primary-subtle text-primary mb-2 small"><?php echo htmlspecialchars($p['category_name']); ?></span>
              <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($p['product_name']); ?></h6>
              <p class="text-muted small flex-grow-1"><?php echo htmlspecialchars(substr($p['description'],0,60)); ?>...</p>
              <div class="d-flex align-items-center justify-content-between mt-2">
                <span class="fw-bold text-primary fs-5">₹<?php echo number_format($p['price'],2); ?></span>
                <span class="small <?php echo $p['stock']>0?'text-success':'text-danger'; ?>">
                  <i class="bi bi-<?php echo $p['stock']>0?'check':'x'; ?>-circle"></i>
                  <?php echo $p['stock']>0 ? 'In Stock ('.$p['stock'].')' : 'Out of Stock'; ?>
                </span>
              </div>
              <div class="d-flex gap-2 mt-3">
                <a href="product_detail.php?id=<?php echo $p['product_id']; ?>" class="btn btn-outline-primary btn-sm flex-grow-1">Details</a>
                <a href="customer/add_to_cart.php?id=<?php echo $p['product_id']; ?>" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-cart-plus"></i> Add</a>
              </div>
            </div>
          </div>
        </div>
        <?php $ei++; endwhile; ?>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
