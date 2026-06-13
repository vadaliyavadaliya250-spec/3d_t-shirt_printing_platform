<?php
session_start();
include '../includes/config.php';
if(!isset($_SESSION['emp_id'])) redirect('login.php');
$eid = $_SESSION['emp_id'];

$success = ''; $error = '';

// Handle order placement
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['place_order'])) {
    $cust_name    = sanitize($conn, $_POST['customer_name']);
    $cust_mobile  = sanitize($conn, $_POST['customer_mobile']);
    $cust_address = sanitize($conn, $_POST['customer_address']);
    $today        = date('Y-m-d');

    $product_ids = $_POST['product_id'] ?? [];
    $quantities  = $_POST['quantity']   ?? [];

    if(empty($product_ids)) {
        $error = 'Please select at least one product.';
    } else {
        $total = 0;
        $items = [];
        foreach($product_ids as $i => $pid) {
            $pid = (int)$pid;
            $qty = (int)($quantities[$i] ?? 1);
            if($pid <= 0 || $qty <= 0) continue;
            $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM PRODUCT_TABLE WHERE product_id=$pid"));
            if($p && $p['stock'] >= $qty) {
                $items[] = ['pid'=>$pid,'qty'=>$qty,'price'=>$p['price']];
                $total  += $p['price'] * $qty;
            }
        }
        if(empty($items)) {
            $error = 'No valid products selected or stock insufficient.';
        } else {
            // Insert order
            mysqli_query($conn,"INSERT INTO ORDER_TABLE (emp_id,order_date,order_status,total_amount,order_type,customer_name,customer_mobile,customer_address)
              VALUES ($eid,'$today','Pending',$total,'COD','$cust_name','$cust_mobile','$cust_address')");
            $oid = mysqli_insert_id($conn);

            foreach($items as $it) {
                mysqli_query($conn,"INSERT INTO ORDER_ITEM_TABLE (order_id,product_id,quantity,price) VALUES ($oid,{$it['pid']},{$it['qty']},{$it['price']})");
                mysqli_query($conn,"UPDATE PRODUCT_TABLE SET stock=stock-{$it['qty']} WHERE product_id={$it['pid']}");
            }
            mysqli_query($conn,"INSERT INTO PAYMENT_TABLE (order_id,payment_type,payment_status,payment_date,amount) VALUES ($oid,'COD','Pending','$today',$total)");
            mysqli_query($conn,"INSERT INTO DELIVERY_TABLE (order_id,emp_id,delivery_status) VALUES ($oid,$eid,'Processing')");

            $success = "COD Order #$oid placed successfully! Total: ₹".number_format($total,2);
        }
    }
}

$products = mysqli_query($conn,"SELECT p.*,c.category_name FROM PRODUCT_TABLE p
  JOIN SUBCATEGORY_TABLE s ON p.subcategory_id=s.subcategory_id
  JOIN CATEGORY_TABLE c ON s.category_id=c.category_id
  WHERE p.stock > 0 ORDER BY c.category_name, p.product_name");
$prod_list = [];
while($p = mysqli_fetch_assoc($products)) $prod_list[] = $p;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>Place COD Order – Employee</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'emp_nav.php'; ?>

<div style="margin-left:230px;padding:25px;margin-top:60px;">
  <h4 class="fw-bold mb-1"><i class="bi bi-bag-plus"></i> Place COD Order</h4>
  <p class="text-muted mb-4">Create a Cash on Delivery order for a walk-in or phone customer</p>

  <?php if($success): ?>
  <div class="alert alert-success d-flex align-items-center gap-2">
    <i class="bi bi-check-circle fs-5"></i> <?php echo $success; ?>
    <a href="place_order.php" class="btn btn-sm btn-success ms-auto">+ New Order</a>
    <a href="my_orders.php" class="btn btn-sm btn-outline-success">View Orders</a>
  </div>
  <?php endif; ?>
  <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

  <form method="POST">
    <div class="row g-4">
      <!-- Customer Info -->
      <div class="col-md-5">
        <div class="card border-0 shadow-sm p-4 h-100">
          <h6 class="fw-bold mb-3"><i class="bi bi-person-lines-fill text-success"></i> Customer Details</h6>
          <div class="mb-3">
            <label class="form-label fw-semibold">Customer Name <span class="text-danger">*</span></label>
            <input type="text" name="customer_name" class="form-control" placeholder="Full name" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
            <input type="text" name="customer_mobile" class="form-control" placeholder="10-digit mobile number" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Delivery Address</label>
            <textarea name="customer_address" class="form-control" rows="3" placeholder="House no, area, city..."></textarea>
          </div>
          <div class="alert alert-info small mb-0">
            <i class="bi bi-cash-coin"></i> Payment method: <strong>Cash on Delivery</strong><br>
            Collect payment at time of delivery.
          </div>
        </div>
      </div>

      <!-- Products -->
      <div class="col-md-7">
        <div class="card border-0 shadow-sm p-4">
          <h6 class="fw-bold mb-3"><i class="bi bi-box text-success"></i> Select Products</h6>

          <div id="product-rows">
            <div class="product-row row g-2 mb-3 align-items-end">
              <div class="col-7">
                <label class="form-label fw-semibold small">Product</label>
                <select name="product_id[]" class="form-select product-select" onchange="updatePrice(this)">
                  <option value="">-- Select Product --</option>
                  <?php foreach($prod_list as $p): ?>
                  <option value="<?php echo $p['product_id']; ?>" data-price="<?php echo $p['price']; ?>" data-stock="<?php echo $p['stock']; ?>">
                    <?php echo htmlspecialchars($p['product_name']); ?> – ₹<?php echo number_format($p['price'],2); ?> (Stock: <?php echo $p['stock']; ?>)
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-2">
                <label class="form-label fw-semibold small">Qty</label>
                <input type="number" name="quantity[]" class="form-control qty-input" value="1" min="1" onchange="calcTotal()">
              </div>
              <div class="col-2">
                <label class="form-label fw-semibold small">Price</label>
                <input type="text" class="form-control price-display bg-light" readonly placeholder="₹0">
              </div>
              <div class="col-1">
                <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="removeRow(this)" style="margin-top:28px;">✕</button>
              </div>
            </div>
          </div>

          <button type="button" class="btn btn-outline-success btn-sm mb-3" onclick="addRow()">
            <i class="bi bi-plus-circle"></i> Add Another Product
          </button>

          <!-- Total -->
          <div class="card p-3" style="background:#e0f2f1;border:none;">
            <div class="d-flex justify-content-between fw-bold fs-5">
              <span>Order Total (COD)</span>
              <span id="grand-total" class="text-success">₹0.00</span>
            </div>
          </div>

          <button type="submit" name="place_order" class="btn w-100 mt-3 py-2 fw-bold text-white fs-5" style="background:#00695c;">
            <i class="bi bi-bag-check"></i> Confirm COD Order
          </button>
        </div>
      </div>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const productOptions = `<?php
$opts = '<option value="">-- Select Product --</option>';
foreach($prod_list as $p) {
    $opts .= '<option value="'.$p['product_id'].'" data-price="'.$p['price'].'" data-stock="'.$p['stock'].'">'.htmlspecialchars($p['product_name']).' – ₹'.number_format($p['price'],2).' (Stock: '.$p['stock'].')</option>';
}
echo $opts;
?>`;

function addRow() {
    const container = document.getElementById('product-rows');
    const div = document.createElement('div');
    div.className = 'product-row row g-2 mb-3 align-items-end';
    div.innerHTML = `
      <div class="col-7">
        <label class="form-label fw-semibold small">Product</label>
        <select name="product_id[]" class="form-select product-select" onchange="updatePrice(this)">${productOptions}</select>
      </div>
      <div class="col-2">
        <label class="form-label fw-semibold small">Qty</label>
        <input type="number" name="quantity[]" class="form-control qty-input" value="1" min="1" onchange="calcTotal()">
      </div>
      <div class="col-2">
        <label class="form-label fw-semibold small">Price</label>
        <input type="text" class="form-control price-display bg-light" readonly placeholder="₹0">
      </div>
      <div class="col-1">
        <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="removeRow(this)" style="margin-top:28px;">✕</button>
      </div>`;
    container.appendChild(div);
}

function removeRow(btn) {
    const rows = document.querySelectorAll('.product-row');
    if(rows.length > 1) { btn.closest('.product-row').remove(); calcTotal(); }
}

function updatePrice(sel) {
    const opt = sel.options[sel.selectedIndex];
    const price = parseFloat(opt.dataset.price || 0);
    const row = sel.closest('.product-row');
    row.querySelector('.price-display').value = price > 0 ? '₹' + price.toFixed(2) : '';
    calcTotal();
}

function calcTotal() {
    let total = 0;
    document.querySelectorAll('.product-row').forEach(row => {
        const sel = row.querySelector('.product-select');
        const qty = parseInt(row.querySelector('.qty-input').value) || 0;
        const opt = sel.options[sel.selectedIndex];
        const price = parseFloat(opt.dataset?.price || 0);
        total += price * qty;
    });
    document.getElementById('grand-total').textContent = '₹' + total.toFixed(2);
}
</script>
</body>
</html>
