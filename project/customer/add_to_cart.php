<?php
session_start();
include '../includes/config.php';
if(!isCustomerLoggedIn()) redirect('../login.php');
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) redirect('../products.php');

$cid = $_SESSION['customer_id'];
$pid = (int)$_GET['id'];

// Get or create cart
$cart_res = mysqli_query($conn, "SELECT cart_id FROM CART_TABLE WHERE c_id=$cid");
if(mysqli_num_rows($cart_res)==0) {
    mysqli_query($conn, "INSERT INTO CART_TABLE (c_id) VALUES ($cid)");
    $cart_id = mysqli_insert_id($conn);
} else {
    $cart_id = mysqli_fetch_assoc($cart_res)['cart_id'];
}

// Check if item already in cart
$existing = mysqli_query($conn, "SELECT cart_item_id, quantity FROM CART_ITEM_TABLE WHERE cart_id=$cart_id AND product_id=$pid");
if(mysqli_num_rows($existing) > 0) {
    $ex = mysqli_fetch_assoc($existing);
    $newqty = $ex['quantity'] + 1;
    mysqli_query($conn, "UPDATE CART_ITEM_TABLE SET quantity=$newqty WHERE cart_item_id={$ex['cart_item_id']}");
} else {
    mysqli_query($conn, "INSERT INTO CART_ITEM_TABLE (cart_id, product_id, quantity) VALUES ($cart_id, $pid, 1)");
}
redirect('cart.php');
?>
