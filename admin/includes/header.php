<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// 1. Kiểm tra quyền Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php"); 
    exit();
}

// 2. Nhúng DB (đã fix lỗi require_once lần trước)
require_once __DIR__ . '/db.php'; 
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - The Watch World</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
    body {
        font-family: 'Poppins', sans-serif;
    }

    .sidebar {
        box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
    }

    .admin-sidebar .nav-link {
        font-weight: 500;
        color: #555;
        text-transform: uppercase;
        padding: 12px 20px;
        font-size: 14px;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
    }

    .admin-sidebar .nav-link i {
        font-size: 18px;
        color: #333;
        margin-right: 10px;
    }

    .admin-sidebar .nav-link:hover,
    .admin-sidebar .nav-link.active {
        color: #AE1C9A !important;
        background-color: #f8f9fa;
    }

    .navbar-brand {
        font-weight: 600;
        letter-spacing: 1px;
    }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark bg-dark sticky-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo APP_URL; ?>/index.php">
                <i class="bi bi-watch me-2"></i>THE WATCH WORLD
            </a>
            <div class="d-flex align-items-center">
                <span class="navbar-text me-3 text-white">
                    Hi, <strong><?php echo $_SESSION['user_login'] ?? 'Admin'; ?></strong>
                </span>
                <a href="<?php echo APP_URL; ?>/index.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-home me-1"></i> Home Page
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse shadow-sm"
                style="min-height: 100vh;">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column admin-sidebar">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo APP_URL; ?>/admin/">
                                <i class="bi bi-grid-1x2"></i> DASHBOARD
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo APP_URL; ?>/admin/categories/index.php">
                                <i class="bi bi-tags"></i> CATEGORIES
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo APP_URL; ?>/admin/products/index.php">
                                <i class="bi bi-clock-history"></i> PRODUCTS
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo APP_URL; ?>/admin/product_images/index.php">
                                <i class="bi bi-images"></i> IMAGES
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo APP_URL; ?>/admin/orders/index.php">
                                <i class="bi bi-bag"></i> ORDERS
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo APP_URL; ?>/admin/customers/index.php">
                                <i class="bi bi-person-badge"></i> CUSTOMERS
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">