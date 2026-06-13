<?php
session_start();
include '../includes/config.php';
if(!isCustomerLoggedIn()) redirect('../login.php');
$cid = $_SESSION['customer_id'];
$pid = (int)($_GET['id'] ?? 0);
if($pid > 0) {
    $check = mysqli_query($conn,"SELECT wishlist_id FROM WISHLIST_TABLE WHERE c_id=$cid AND product_id=$pid");
    if(mysqli_num_rows($check)==0) {
        mysqli_query($conn,"INSERT INTO WISHLIST_TABLE (c_id,product_id) VALUES ($cid,$pid)");
    }
}
$ref = $_SERVER['HTTP_REFERER'] ?? '../products.php';
redirect($ref);
?>
