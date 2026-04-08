<?php
// 1. Kiểm tra bảo mật và kết nối
require_once '../config.php'; // Sử dụng file config chung của hệ thống

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra quyền Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// 2. Lấy dữ liệu thực tế từ Database (Sử dụng PDO)
try {
    // Tổng số danh mục
    $totalCategories = $conn->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    
    // Tổng số sản phẩm
    $totalProducts = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn(); 
    
    // Tổng số đơn hàng
    $totalOrders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    
    // Tổng số khách hàng (Customer)
    $totalUsers = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();

    // Doanh thu (Chỉ tính đơn hoàn thành)
    $totalRevenue = $conn->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status = 'completed'")->fetchColumn();

    // 5 đơn hàng mới nhất để hiển thị bảng
    $stmtRecent = $conn->query("
        SELECT orders.code_id, orders.total, orders.status, orders.created_at, users.first_name, users.last_name 
        FROM orders 
        JOIN users ON orders.user_id = users.id 
        ORDER BY orders.created_at DESC LIMIT 5
    ");
    $recentOrders = $stmtRecent->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $dbError = "Connection data failed: " . $e->getMessage();
    $totalCategories = $totalProducts = $totalOrders = $totalUsers = $totalRevenue = 0;
    $recentOrders = [];
}

// Include Header (Chứa CSS và Navbar)
include 'includes/header.php'; 
?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center pb-2 mb-4 border-bottom">
        <h1 class="h4 text-uppercase fw-light" style="letter-spacing: 2px;">Executive Summary</h1>
        <span class="text-muted small">Welcome, <strong><?= htmlspecialchars($_SESSION['user_login'] ?? 'Admin') ?></strong></span>
    </div>

    <?php if (isset($dbError)): ?>
        <div class="alert alert-danger border-0 shadow-sm" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?= $dbError; ?>
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-5">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm border-top border-dark border-3 h-100">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small mb-3">Total Revenue</h6>
                    <h2 class="fw-light mb-2">$<?= number_format($totalRevenue, 2) ?></h2>
                    <p class="text-success small mb-0"><i class="fas fa-check-circle"></i> Completed orders</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm border-top border-dark border-3 h-100">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small mb-3">Products In Stock</h6>
                    <h2 class="fw-light mb-2"><?= $totalProducts ?></h2>
                    <a href="products/index.php" class="text-dark small text-decoration-none">Manage Inventory <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm border-top border-dark border-3 h-100">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small mb-3">Active Orders</h6>
                    <h2 class="fw-light mb-2"><?= $totalOrders ?></h2>
                    <a href="orders.php" class="text-dark small text-decoration-none">View All Orders <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm border-top border-dark border-3 h-100">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small mb-3">Total Customers</h6>
                    <h2 class="fw-light mb-2"><?= $totalUsers ?></h2>
                    <a href="users.php" class="text-dark small text-decoration-none">Client List <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white p-4 shadow-sm border">
        <h5 class="mb-4 text-uppercase fw-normal" style="font-size: 0.9rem; letter-spacing: 1px;">Recent Transactions</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr class="small text-uppercase text-muted">
                        <th>Order ID</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recentOrders)): ?>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td class="fw-bold"><?= $order['code_id'] ?></td>
                                <td><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></td>
                                <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                <td>$<?= number_format($order['total'], 2) ?></td>
                                <td>
                                    <span class="badge bg-<?= $order['status'] == 'completed' ? 'success' : ($order['status'] == 'pending' ? 'warning' : 'primary') ?> text-uppercase p-2" style="font-size: 0.65rem;">
                                        <?= $order['status'] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No recent activities.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
 </div>

<?php include 'includes/footer.php'; ?>