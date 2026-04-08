<?php
include '../includes/db.php';

// Đồng bộ biến kết nối nếu db.php dùng $conn
if (!isset($pdo) && isset($conn)) { $pdo = $conn; }

// Truy vấn lấy danh sách sản phẩm kèm tên danh mục
try {
    $query = "SELECT p.*, c.category_name 
              FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              ORDER BY p.id DESC";
    $products = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error loading products: " . $e->getMessage());
}
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-uppercase fw-bold" style="letter-spacing: 1px;">Product Inventory</h3>
        <a href="add.php" class="btn btn-dark px-4 shadow-sm">
            <i class="bi bi-plus-lg"></i> ADD NEW WATCH
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Movement</th>
                            <th>Material</th>
                            <th>Size</th>
                            <th class="text-center pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($products) > 0): ?>
                            <?php foreach($products as $p): ?>
                            <tr>
                                <td class="ps-3 text-muted">#<?= $p['id'] ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($p['product_name']) ?></td>
                                <td>
                                    <span class="badge rounded-pill bg-light text-dark border">
                                        <?= htmlspecialchars($p['category_name'] ?? 'Uncategorized') ?>
                                    </span>
                                </td>
                                <td class="fw-bold text-primary">$<?= number_format($p['price'], 2) ?></td>
                                <td><?= htmlspecialchars($p['movement'] ?: '-') ?></td>
                                <td><?= htmlspecialchars($p['case_material'] ?: '-') ?></td>
                                <td><?= htmlspecialchars($p['case_size'] ?: '-') ?></td>
                                <td class="text-center pe-3">
                                    <div class="btn-group">
                                        <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-dark">
                                            Edit
                                        </a>
                                        <a href="delete.php?id=<?= $p['id'] ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Are you sure you want to delete this timepiece?')">
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    No products found in the inventory.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>