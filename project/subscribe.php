<?php
session_start();
include 'includes/config.php';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['email'])) {
    $email = sanitize($conn, $_POST['email']);
    $check = mysqli_query($conn, "SELECT subscriber_id FROM SUBSCRIBER_TABLE WHERE email='$email'");
    if(mysqli_num_rows($check)==0) {
        mysqli_query($conn, "INSERT INTO SUBSCRIBER_TABLE (email) VALUES ('$email')");
    }
}
header("Location: ".$_SERVER['HTTP_REFERER'] ?? 'index.php');
exit;
?>
