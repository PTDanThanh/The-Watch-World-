<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Bảo mật: Chỉ admin mới được vào
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); exit();
}

$success = ""; $error = "";

// XỬ LÝ THÊM THƯƠNG HIỆU MỚI
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_add_brand'])) {
    $name = trim($_POST['brand_name']);
    if (!empty($name)) {
        try {
            $stmt = $conn->prepare("INSERT INTO brands (name) VALUES (?)");
            $stmt->execute([$name]);
            $success = "Đã thêm thương hiệu '$name' thành công!";
        } catch (PDOException $e) { $error = "Lỗi: " . $e->getMessage(); }
    }
}

// LẤY DANH SÁCH THƯƠNG HIỆU
$brands = $conn->query("SELECT * FROM brands ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Brands Management - The Watch World</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Dùng lại bộ CSS Luxury của bạn */
        :root { --luxury-dark: #4B2E2B; --luxury-light: #FAFAFA; }
        body { background-color: var(--luxury-light); font-family: 'Segoe UI', sans-serif; }
        .bg-luxury { background-color: var(--luxury-dark) !important; }
        #sidebar { background: #fff; border-right: 1px solid #EAEAEA; min-height: 100vh; }
        .nav-link { color: #666; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; padding: 15px 20px; }
        .nav-link.active { color: var(--luxury-dark); border-right: 3px solid var(--luxury-dark); font-weight: 600; }
        .luxury-table-wrapper { background: #fff; padding: 30px; border: 1px solid #EAEAEA; margin-top: 20px; }
        .btn-luxury { background: var(--luxury-dark); color: #EADBC8; border-radius: 0; text-transform: uppercase; letter-spacing: 1px; }
        .btn-luxury:hover { background: #351f1d; color: #fff; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-luxury sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="index.php"><i class="fas fa-gem me-2"></i> THE WATCH WORLD</a>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Sign Out</a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-th-large"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="brands.php"><i class="fas fa-copyright"></i> Brands</a></li>
                    <li class="nav-item"><a class="nav-link" href="categories.php"><i class="fas fa-tags"></i> Categories</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php"><i class="fas fa-clock"></i> Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="orders.php"><i class="fas fa-shopping-bag"></i> Orders</a></li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                <h1 class="h3 text-uppercase" style="letter-spacing: 2px; color: var(--luxury-dark);">Brands Management</h1>
                <button class="btn btn-luxury" data-bs-toggle="modal" data-bs-target="#addBrandModal">
                    <i class="fas fa-plus me-2"></i> Add Brand
                </button>
            </div>

            <?php if($success): ?> <div class="alert alert-success"><?= $success ?></div> <?php endif; ?>

            <div class="luxury-table-wrapper">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Brand Name</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($brands as $b): ?>
                        <tr>
                            <td>#<?= $b['id'] ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($b['name']) ?></td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td class="text-end">
                                <a href="#" class="btn btn-sm btn-outline-secondary"><i class="fas fa-edit"></i></a>
                                <a href="delete_brand.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa thương hiệu này?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="addBrandModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">NEW BRAND</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label class="form-label text-uppercase small fw-bold">Brand Name</label>
                <input type="text" name="brand_name" class="form-control" placeholder="e.g. Rolex" required>
            </div>
            <div class="modal-footer">
                <button type="submit" name="btn_add_brand" class="btn btn-luxury w-100">Save Brand</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>