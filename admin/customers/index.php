<?php
include '../includes/db.php';

// FIX LỖI: Đồng bộ biến kết nối
if (!isset($pdo) && isset($conn)) { 
    $pdo = $conn; 
}

// Kiểm tra kết nối trước khi truy vấn
try {
    // Truy vấn lấy thêm trường address và password (password thường chỉ để check tồn tại)
    $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi truy vấn: " . $e->getMessage());
}

include '../includes/header.php';
?>

<div class="container-fluid mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-uppercase fw-bold" style="letter-spacing: 1px;">Customer Management</h3>
        <a href="add.php" class="btn btn-dark px-4 shadow-sm">
             <i class="bi bi-person-plus"></i> + ADD CUSTOMER
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Password</th>
                            <th>Role</th>
                            <th class="text-center pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($customers) > 0): ?>
                            <?php foreach ($customers as $user): ?>
                            <tr>
                                <td class="ps-3 text-muted">#<?= $user['id'] ?></td>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($user['first_name'] ?? '-') ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($user['last_name'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['phone'] ?? '-') ?></td>
                                <td class="small text-muted" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    <?= htmlspecialchars($user['address'] ?? '-') ?>
                                </td>
                                <td>
                                    <span class="text-muted">••••••••</span> 
                                </td>
                                <td>
                                    <?php if(($user['role'] ?? 'customer') == 'admin'): ?>
                                        <span class="badge bg-danger text-uppercase">Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-info text-dark text-uppercase">Customer</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center pe-3">
                                    <div class="btn-group">
                                        <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-dark">Edit</a>
                                        <a href="delete.php?id=<?= $user['id'] ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Are you sure you want to delete this customer?');">
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">No customers found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>