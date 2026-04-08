<?php
// BƯỚC 1: Kết nối cơ sở dữ liệu
include '../includes/db.php'; 

// FIX LỖI: Đồng bộ biến kết nối (Nếu db.php dùng $conn thì gán sang $pdo)
if (!isset($pdo) && isset($conn)) { 
    $pdo = $conn; 
}

// BƯỚC 2: Xử lý Logic
// Lấy danh sách danh mục để đổ vào thẻ <select>
try {
    $categories = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();
} catch (Exception $e) {
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "INSERT INTO products (
                product_name, category_id, price, stock, 
                movement, case_material, case_size, 
                short_description, description
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['product_name'], 
        $_POST['category_id'], 
        $_POST['price'], 
        $_POST['stock'], 
        $_POST['movement'], 
        $_POST['case_material'], 
        $_POST['case_size'], 
        $_POST['short_description'], 
        $_POST['description']
    ]);
    
    header("Location: index.php");
    exit();
}

// BƯỚC 3: Hiển thị giao diện
$page_title = "Add New Watch"; 
include '../includes/header.php'; 
?>

<div class="container mt-5 mb-5">
    <div class="card p-4 mx-auto shadow-sm" style="max-width: 900px; border-radius: 0;">
        <h4 class="mb-4 text-center text-uppercase fw-bold" style="letter-spacing: 2px;">Add New Products</h4>
        
        <form method="POST">
            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label small fw-bold text-muted">PRODUCT NAME</label>
                    <input type="text" name="product_name" class="form-control" placeholder="e.g. Rolex Submariner" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">CATEGORY</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Choose Brand...</option>
                        <?php foreach($categories as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['category_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted">PRICE ($)</label>
                    <input type="number" name="price" class="form-control" step="0.01" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted">STOCK</label>
                    <input type="number" name="stock" class="form-control" value="1" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">MOVEMENT</label>
                    <select name="movement" class="form-select">
                        <option value="Automatic">Automatic</option>
                        <option value="Quartz">Quartz</option>
                        <option value="Manual">Manual</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">CASE MATERIAL</label>
                    <input type="text" name="case_material" class="form-control" placeholder="e.g. Oystersteel">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">CASE SIZE</label>
                    <input type="text" name="case_size" class="form-control" placeholder="e.g. 41mm">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">SHORT DESCRIPTION</label>
                <textarea name="short_description" class="form-control" rows="2" placeholder="Brief highlight of the watch..."></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">FULL DESCRIPTION</label>
                <textarea name="description" class="form-control" rows="5" placeholder="Detailed specifications and history..."></textarea>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-dark py-2 fw-bold">SAVE PRODUCT</button>
                <a href="index.php" class="btn btn-light border py-2">BACK TO LIST</a>
            </div>
        </form>
    </div>
</div>

<?php 
include '../includes/footer.php'; 
?>