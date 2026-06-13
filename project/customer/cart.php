<?php
session_start();
include '../includes/config.php';
if(!isCustomerLoggedIn()) redirect('../login.php');
$cid = $_SESSION['customer_id'];

// Get or create cart
$cart_res = mysqli_query($conn, "SELECT cart_id FROM CART_TABLE WHERE c_id=$cid");
if(mysqli_num_rows($cart_res)==0) {
    mysqli_query($conn, "INSERT INTO CART_TABLE (c_id) VALUES ($cid)");
    $cart_id = mysqli_insert_id($conn);
} else {
    $cart_id = mysqli_fetch_assoc($cart_res)['cart_id'];
}

// Remove item
if(isset($_GET['remove'])) {
    $rmid = (int)$_GET['remove'];
    mysqli_query($conn, "DELETE FROM CART_ITEM_TABLE WHERE cart_item_id=$rmid AND cart_id=$cart_id");
    redirect('cart.php');
}

// Place order
if(isset($_POST['checkout'])) {
    $items = mysqli_query($conn, "SELECT ci.*, p.price, p.stock FROM CART_ITEM_TABLE ci JOIN PRODUCT_TABLE p ON ci.product_id=p.product_id WHERE ci.cart_id=$cart_id");
    $total = 0;
    $rows = [];
    while($it = mysqli_fetch_assoc($items)) { $rows[]=$it; $total += $it['price']*$it['quantity']; }
    if(count($rows)>0) {
        $today = date('Y-m-d');
        $pay_type = sanitize($conn, $_POST['payment_type'] ?? 'COD');
        mysqli_query($conn, "INSERT INTO ORDER_TABLE (c_id,order_date,order_status,total_amount) VALUES ($cid,'$today','Pending',$total)");
        $order_id = mysqli_insert_id($conn);
        foreach($rows as $it) {
            mysqli_query($conn, "INSERT INTO ORDER_ITEM_TABLE (order_id,product_id,quantity,price) VALUES ($order_id,{$it['product_id']},{$it['quantity']},{$it['price']})");
            mysqli_query($conn, "UPDATE PRODUCT_TABLE SET stock=stock-{$it['quantity']} WHERE product_id={$it['product_id']}");
        }
        mysqli_query($conn, "INSERT INTO PAYMENT_TABLE (order_id,payment_type,payment_status,payment_date,amount) VALUES ($order_id,'$pay_type','Pending','$today',$total)");
        mysqli_query($conn, "INSERT INTO DELIVERY_TABLE (order_id,delivery_status) VALUES ($order_id,'Processing')");
        mysqli_query($conn, "DELETE FROM CART_ITEM_TABLE WHERE cart_id=$cart_id");
        redirect("orders.php?success=1");
    }
}

$items = mysqli_query($conn, "SELECT ci.*, p.product_name, p.price FROM CART_ITEM_TABLE ci JOIN PRODUCT_TABLE p ON ci.product_id=p.product_id WHERE ci.cart_id=$cart_id");
$total = 0; $cart_rows = [];
while($it = mysqli_fetch_assoc($items)) { $cart_rows[]=$it; $total += $it['price']*$it['quantity']; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Cart – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f8f9fa;">
<?php
// Reuse customer sidebar inline
include 'dashboard_nav.php';
?>
<div class="cust-content" style="margin-top:60px;">
  <h4 class="fw-bold mb-4"><i class="bi bi-cart3"></i> My Cart</h4>
  <?php if(empty($cart_rows)): ?>
  <div class="text-center py-5">
    <div class="fs-1">🛒</div>
    <h5 class="mt-3">Your cart is empty</h5>
    <a href="../products.php" class="btn btn-primary mt-2">Start Shopping</a>
  </div>
  <?php else: ?>
  <div class="row g-4">
    <div class="col-md-8">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
          <table class="table mb-0">
            <thead class="table-light"><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th>Remove</th></tr></thead>
            <tbody>
              <?php foreach($cart_rows as $it): ?>
              <tr>
                <td class="align-middle fw-semibold"><?php echo htmlspecialchars($it['product_name']); ?></td>
                <td class="align-middle">₹<?php echo number_format($it['price'],2); ?></td>
                <td class="align-middle"><?php echo $it['quantity']; ?></td>
                <td class="align-middle fw-bold text-primary">₹<?php echo number_format($it['price']*$it['quantity'],2); ?></td>
                <td class="align-middle"><a href="cart.php?remove=<?php echo $it['cart_item_id']; ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm p-4">
        <h6 class="fw-bold mb-3">Order Summary</h6>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Subtotal</span><span>₹<?php echo number_format($total,2); ?></span></div>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Shipping</span><span class="text-success">Free</span></div>
        <hr>
        <div class="d-flex justify-content-between fw-bold fs-5"><span>Total</span><span class="text-primary">₹<?php echo number_format($total,2); ?></span></div>
        <form method="POST" class="mt-3">
          <label class="form-label fw-semibold">Payment Method</label>
          <select name="payment_type" class="form-select mb-3">
            <option value="COD">Cash on Delivery</option>
            <option value="UPI">UPI</option>
            <option value="Card">Credit/Debit Card</option>
            <option value="Net Banking">Net Banking</option>
          </select>
          <button name="checkout" class="btn btn-primary w-100 py-2 fw-bold">Place Order</button>
        </form>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
