<?php
include '../includes/db.php';

if (!isset($pdo) && isset($conn)) { $pdo = $conn; }

try {
    // SQL tối ưu: Chỉ lấy các trường cần thiết để hiển thị bảng
    $stmt = $pdo->query("SELECT o.id, o.code_id, o.total, o.status, o.created_date, u.first_name, u.last_name 
                         FROM orders o 
                         LEFT JOIN users u ON o.user_id = u.id 
                         ORDER BY o.id DESC");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi truy vấn: " . $e->getMessage());
}

include '../includes/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-uppercase fw-bold">Order Management</h3>
        <a href="add.php" class="btn btn-dark shadow-sm">+ ADD ORDER</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Order Code</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($orders) > 0): ?>
                            <?php foreach ($orders as $o): ?>
                            <tr>
                                <td class="ps-3 text-muted">#<?= $o['id'] ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($o['code_id'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars(($o['first_name'] ?? '') . ' ' . ($o['last_name'] ?? '')) ?: 'Guest' ?></td>
                                <td><?= date('d/m/Y', strtotime($o['created_date'])) ?></td>
                                <td class="fw-bold text-danger">$<?= number_format($o['total'], 2) ?></td>
                                <td>
                                    <?php 
                                        $statusClass = [
                                            'completed' => 'success',
                                            'pending' => 'warning text-dark',
                                            'processing' => 'info',
                                            'cancelled' => 'danger'
                                        ];
                                        $cls = $statusClass[$o['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge rounded-pill bg-<?= $cls ?>">
                                        <?= ucfirst($o['status']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="edit.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="delete.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center py-4">No orders found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>