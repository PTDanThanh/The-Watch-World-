<?php
session_start();

require_once '../config.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = (int)$_GET['id'];

    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        // Có thể thêm message thành công
    }
}

// Redirect về cart page
header('Location: ../cart.php');
exit;
?>