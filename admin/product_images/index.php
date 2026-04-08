<?php
include '../includes/db.php';
if (!isset($pdo) && isset($conn)) { $pdo = $conn; }

try {
    // 1. Sửa SQL: Bỏ JOIN với bảng products vì chỉ cần lấy product_id có sẵn trong bảng pi
    // 2. Không truy vấn bất kỳ cột 'status' nào
    $sql = "SELECT id, product_id, filename 
            FROM product_images 
            ORDER BY id DESC";
    $images = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi: " . $e->getMessage());
}

include '../includes/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-uppercase fw-bold">Product Images Management</h3>
        <a href="add.php" class="btn btn-dark shadow-sm">+ UPLOAD IMAGE</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Preview</th>
                            <th>Product ID</th>
                            <th>Filename</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($images) > 0): ?>
                        <?php foreach ($images as $img): ?>
                        <tr>
                            <td class="ps-3 text-muted">#<?= $img['id'] ?></td>
                            <td>
                                <img src="../../img/<?= $img['filename'] ?>" alt="img"
                                    style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                            </td>
                            <td class="fw-bold text-primary">PID-<?= $img['product_id'] ?></td>
                            <td class="text-muted small"><?= htmlspecialchars($img['filename']) ?></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="edit.php?id=<?= $img['id'] ?>" class="btn btn-sm btn-outline-dark">Edit</a>
                                    <a href="delete.php?id=<?= $img['id'] ?>" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Xóa ảnh này?');">
                                        Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No images found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>