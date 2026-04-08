<?php
include '../includes/db.php';
if (!isset($pdo) && isset($conn)) { $pdo = $conn; }

// 1. Kiểm tra ID đầu vào
$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) {
    header('Location: index.php');
    exit();
}

$error = "";
$success = "";

// 2. Xử lý POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['category_name']); // Dùng trim để loại bỏ khoảng trắng thừa
    
    if (!empty($name)) {
        $stmt = $pdo->prepare("UPDATE categories SET category_name = ? WHERE id = ?");
        if ($stmt->execute([$name, $id])) {
            // Chuyển hướng kèm theo thông báo thành công (tùy chọn)
            header('Location: index.php?msg=updated');
            exit();
        } else {
            $error = "Could not update database.";
        }
    } else {
        $error = "Category name cannot be empty.";
    }
}

// 3. Lấy dữ liệu hiển thị (Fetch)
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$cat = $stmt->fetch(PDO::FETCH_ASSOC);

// Nếu ID không tồn tại trong DB
if (!$cat) {
    die("Category not found!");
}
?>

<?php include '../includes/header.php'; ?>

<div class="container py-5">
    <div class="card mx-auto border-0 shadow-sm" style="max-width:500px; border-radius: 12px;">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h2 class="h5 fw-bold text-uppercase" style="letter-spacing: 1px;">Edit Collection</h2>
                <p class="text-muted small">Update the brand name in your inventory</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger small border-0"><?= $error ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-4">
                    <label for="category_name" class="form-label small fw-bold text-muted">COLLECTION NAME</label>
                    <input type="text" 
                           class="form-control form-control-lg border-2 shadow-none shadow-hover" 
                           id="category_name" 
                           name="category_name" 
                           value="<?= htmlspecialchars($cat['category_name']); ?>" 
                           style="border-radius: 8px; font-size: 1rem;"
                           required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-dark btn-lg fw-bold" style="border-radius: 8px; font-size: 0.9rem;">
                        SAVE CHANGES
                    </button>
                    <a href="index.php" class="btn btn-light text-muted small fw-bold">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Hiệu ứng focus chuyên nghiệp */
    .form-control:focus {
        border-color: #000;
        background-color: #fafafa;
    }
    .shadow-hover:hover {
        border-color: #adb5bd;
    }
</style>

<?php include '../includes/footer.php'; ?>