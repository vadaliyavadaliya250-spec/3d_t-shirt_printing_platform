<?php
session_start();
include 'includes/config.php';

if(!isset($_GET['id']) || !is_numeric($_GET['id'])) redirect('products.php');
$pid = (int)$_GET['id'];
$prod = mysqli_fetch_assoc(mysqli_query($conn, "SELECT p.*, s.subcategory_name, c.category_name
  FROM PRODUCT_TABLE p
  JOIN SUBCATEGORY_TABLE s ON p.subcategory_id=s.subcategory_id
  JOIN CATEGORY_TABLE c ON s.category_id=c.category_id
  WHERE p.product_id=$pid"));
if(!$prod) redirect('products.php');

$reviews = mysqli_query($conn, "SELECT r.*, cu.name FROM REVIEW_TABLE r JOIN CUSTOMER_TABLE cu ON r.c_id=cu.c_id WHERE r.product_id=$pid ORDER BY r.created_at DESC");
$review_count = mysqli_num_rows($reviews);
$avg_rating_row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT AVG(rating) as avg_r FROM REVIEW_TABLE WHERE product_id=$pid"));
$avg_rating = round($avg_rating_row['avg_r'] ?? 0, 1);

// Submit review
if($_SERVER['REQUEST_METHOD']==='POST' && isCustomerLoggedIn()) {
    $rating = (int)$_POST['rating'];
    $comment = sanitize($conn, $_POST['comment']);
    $cid = $_SESSION['customer_id'];
    // Check if already reviewed
    $already = mysqli_num_rows(mysqli_query($conn,"SELECT review_id FROM REVIEW_TABLE WHERE c_id=$cid AND product_id=$pid"));
    if($already == 0) {
        mysqli_query($conn, "INSERT INTO REVIEW_TABLE (c_id,product_id,rating,comment) VALUES ($cid,$pid,$rating,'$comment')");
    }
    redirect("product_detail.php?id=$pid");
}

$emojis = ['🏏','👟','⛑️','⚽','🏋️','🦺','👢','🎽','🏐','⚾'];
$emoji = $emojis[($pid-1) % count($emojis)];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($prod['product_name']); ?> – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Home</a></li>
      <li class="breadcrumb-item"><a href="products.php">Products</a></li>
      <li class="breadcrumb-item active"><?php echo htmlspecialchars($prod['product_name']); ?></li>
    </ol>
  </nav>

  <div class="row g-5">
    <div class="col-md-5">
      <div class="product-emoji-box"><?php echo $emoji; ?></div>
    </div>
    <div class="col-md-7">
      <span class="badge bg-primary-subtle text-primary mb-2"><?php echo htmlspecialchars($prod['category_name']); ?></span>
      <h2 class="fw-bold"><?php echo htmlspecialchars($prod['product_name']); ?></h2>
      <div class="d-flex align-items-center gap-2 mb-3">
        <div class="text-warning fs-5">
          <?php for($i=1;$i<=5;$i++) echo $i<=$avg_rating ? '★' : '☆'; ?>
        </div>
        <span class="text-muted small"><?php echo $avg_rating; ?>/5 (<?php echo $review_count; ?> reviews)</span>
      </div>
      <h3 class="text-primary fw-bold mb-3">₹<?php echo number_format($prod['price'],2); ?></h3>
      <p class="text-muted"><?php echo htmlspecialchars($prod['description']); ?></p>
      <div class="mb-3">
        <span class="badge <?php echo $prod['stock']>0?'bg-success':'bg-danger'; ?> fs-6">
          <?php echo $prod['stock']>0 ? 'In Stock ('.$prod['stock'].' available)' : 'Out of Stock'; ?>
        </span>
      </div>
      <div class="d-flex gap-3 flex-wrap">
        <a href="customer/add_to_cart.php?id=<?php echo $pid; ?>" class="btn btn-primary btn-lg px-5">
          <i class="bi bi-cart-plus"></i> Add to Cart
        </a>
        <a href="customer/add_to_wishlist.php?id=<?php echo $pid; ?>" class="btn btn-outline-danger btn-lg">
          <i class="bi bi-heart"></i>
        </a>
      </div>
      <hr class="my-4">
      <div class="row text-center">
        <div class="col-4"><i class="bi bi-truck fs-4 text-primary"></i><p class="small mt-1 mb-0">Free Delivery</p></div>
        <div class="col-4"><i class="bi bi-shield-check fs-4 text-primary"></i><p class="small mt-1 mb-0">Genuine Product</p></div>
        <div class="col-4"><i class="bi bi-arrow-repeat fs-4 text-primary"></i><p class="small mt-1 mb-0">Easy Returns</p></div>
      </div>
    </div>
  </div>

  <!-- Reviews Section -->
  <div class="mt-5">
    <h4 class="fw-bold mb-4">Customer Reviews <span class="badge bg-primary ms-2"><?php echo $review_count; ?></span></h4>

    <?php if(isCustomerLoggedIn()): ?>
    <div class="card border-0 shadow-sm p-4 mb-4" style="background:#f8f9ff;">
      <h6 class="fw-bold mb-3">Write Your Review</h6>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Your Rating</label>
          <div class="d-flex gap-3">
            <?php for($r=5;$r>=1;$r--): ?>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="rating" value="<?php echo $r; ?>" id="r<?php echo $r; ?>" <?php echo $r==5?'checked':''; ?>>
              <label class="form-check-label" for="r<?php echo $r; ?>"><?php echo $r; ?> ★</label>
            </div>
            <?php endfor; ?>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Your Comment</label>
          <textarea name="comment" class="form-control" rows="3" placeholder="Share your experience with this product..." required></textarea>
        </div>
        <button class="btn btn-primary px-4">Submit Review</button>
      </form>
    </div>
    <?php else: ?>
    <div class="alert alert-info mb-4">
      <a href="login.php">Login</a> to write a review for this product.
    </div>
    <?php endif; ?>

    <?php
    // Re-query since num_rows was already used
    $reviews2 = mysqli_query($conn,"SELECT r.*, cu.name FROM REVIEW_TABLE r JOIN CUSTOMER_TABLE cu ON r.c_id=cu.c_id WHERE r.product_id=$pid ORDER BY r.created_at DESC");
    if(mysqli_num_rows($reviews2)==0):
    ?>
    <p class="text-muted">No reviews yet. Be the first to review!</p>
    <?php else: ?>
    <div class="row g-3">
    <?php while($r = mysqli_fetch_assoc($reviews2)): ?>
      <div class="col-md-6">
        <div class="card border-0 shadow-sm p-3 h-100">
          <div class="d-flex align-items-center gap-2 mb-2">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:38px;height:38px;">
              <?php echo strtoupper(substr($r['name'],0,1)); ?>
            </div>
            <div>
              <strong class="small"><?php echo htmlspecialchars($r['name']); ?></strong>
              <div class="text-warning" style="font-size:0.85rem;">
                <?php for($i=1;$i<=5;$i++) echo $i<=$r['rating']?'★':'☆'; ?>
              </div>
            </div>
            <small class="text-muted ms-auto"><?php echo date('d M Y',strtotime($r['created_at'])); ?></small>
          </div>
          <p class="mb-0 small text-muted"><?php echo htmlspecialchars($r['comment']); ?></p>
        </div>
      </div>
    <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
