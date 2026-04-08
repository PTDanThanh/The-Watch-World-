<?php
require_once '../../config.php';

// 1. Lấy ID sản phẩm từ URL
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit();
}

// 2. Lấy dữ liệu sản phẩm hiện tại
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found!");
}

// 3. Lấy danh sách Categories để hiển thị trong ô chọn (Select box)
$categories = $conn->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();

// 4. Xử lý khi nhấn nút Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "UPDATE products SET 
            product_name = ?, 
            category_id = ?, 
            price = ?, 
            stock = ?, 
            movement = ?, 
            case_material = ?, 
            case_size = ?, 
            short_description = ?, 
            description = ? 
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $_POST['product_name'], 
        $_POST['category_id'], 
        $_POST['price'], 
        $_POST['stock'], 
        $_POST['movement'], 
        $_POST['case_material'], 
        $_POST['case_size'], 
        $_POST['short_description'], 
        $_POST['description'],
        $id
    ]);
    
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Edit Product - The Watch World</title>
</head>
<body class="p-5 bg-light">
    <div class="card p-4 mx-auto shadow-sm" style="max-width: 800px; border-radius: 0;">
        <h4 class="mb-4 text-center text-uppercase" style="letter-spacing: 2px;">Edit Timepiece</h4>
        
        <form method="POST">
            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label fw-bold small text-muted">PRODUCT NAME</label>
                    <input type="text" name="product_name" class="form-control" value="<?= htmlspecialchars($product['product_name']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">CATEGORY / BRAND</label>
                    <select name="category_id" class="form-select" required>
                        <?php foreach($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $c['id'] == $product['category_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['category_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold small text-muted">PRICE ($)</label>
                    <input type="number" name="price" class="form-control" step="0.01" value="<?= $product['price'] ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold small text-muted">STOCK</label>
                    <input type="number" name="stock" class="form-control" value="<?= $product['stock'] ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">MOVEMENT</label>
                    <select name="movement" class="form-select">
                        <option value="Quartz" <?= $product['movement'] == 'Quartz' ? 'selected' : '' ?>>Quartz</option>
                        <option value="Automatic" <?= $product['movement'] == 'Automatic' ? 'selected' : '' ?>>Automatic</option>
                        <option value="Manual" <?= $product['movement'] == 'Manual' ? 'selected' : '' ?>>Manual</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">CASE MATERIAL</label>
                    <input type="text" name="case_material" class="form-control" placeholder="e.g. Stainless Steel" value="<?= htmlspecialchars($product['case_material']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">CASE SIZE (mm)</label>
                    <input type="text" name="case_size" class="form-control" placeholder="e.g. 40mm" value="<?= htmlspecialchars($product['case_size']) ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-muted">SHORT DESCRIPTION</label>
                <textarea name="short_description" class="form-control" rows="2"><?= htmlspecialchars($product['short_description']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-muted">FULL DESCRIPTION</label>
                <textarea name="description" class="form-control" rows="5"><?= htmlspecialchars($product['description']) ?></textarea>
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-dark py-2 text-uppercase fw-bold" style="letter-spacing: 1px;">Update Product</button>
                <a href="index.php" class="btn btn-light border py-2 text-uppercase fw-bold small text-muted">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>