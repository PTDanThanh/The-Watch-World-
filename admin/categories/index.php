<?php
// 1. Include Database connection
include '../includes/db.php'; 

/**
 * FIX LOGIC: Bridge $conn and $pdo
 * Nếu db.php dùng $conn, chúng ta gán nó sang $pdo để code bên dưới không bị lỗi "null"
 */
if (!isset($pdo) && isset($conn)) {
    $pdo = $conn;
}

$categories = [];
$dbError = null;

try {
    // Kiểm tra xem biến $pdo đã sẵn sàng chưa
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT id, category_name FROM categories ORDER BY id ASC");
        $stmt->execute();
        $categories = $stmt->fetchAll();
    } else {
        $dbError = "Connection Error: Database variable not found.";
    }
} catch (PDOException $e) {
    $dbError = "Database error: " . htmlspecialchars($e->getMessage());
}

// 2. Include Header Luxury
include '../includes/header.php'; 
?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center pb-2 mb-4 border-bottom">
        <h1 class="h4 text-uppercase fw-light" style="letter-spacing: 2px;">Category Management</h1>
        <a href="add.php" class="btn btn-dark btn-sm px-4 rounded-0 shadow-sm">
            <i class="fas fa-plus me-2"></i>ADD NEW
        </a>
    </div>

    <?php if ($dbError): ?>
        <div class="alert alert-danger border-0 shadow-sm" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $dbError; ?>
        </div>
    <?php else: ?>

    <div class="bg-white p-4 shadow-sm border">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr class="small text-uppercase text-muted" style="letter-spacing: 1.5px;">
                        <th width="10%">#</th>
                        <th>Category Name</th>
                        <th width="20%" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($categories) > 0): ?>
                        <?php 
                        $index = 1; // Số thứ tự hiển thị bắt đầu từ 1
                        foreach($categories as $cat): 
                        ?>
                        <tr>
                            <td class="text-muted"><?php echo $index++; ?></td>
                            <td>
                                <span class="fw-bold" style="color: #4B2E2B;">
                                    <?php echo htmlspecialchars($cat['category_name']); ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="edit.php?id=<?php echo $cat['id']; ?>" 
                                   class="btn btn-sm btn-outline-dark rounded-0 me-2 border-0 hover-brown">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="delete.php?id=<?php echo $cat['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger rounded-0 border-0" 
                                   onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">No categories found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-4 border-top pt-3">
            <a href="../index.php" class="text-muted small text-decoration-none">
                <i class="fas fa-chevron-left me-1"></i> Back to Dashboard
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
    .hover-brown:hover {
        color: #4B2E2B !important;
        background-color: #F8F5F4 !important;
    }
</style>

<?php include '../includes/footer.php'; ?>