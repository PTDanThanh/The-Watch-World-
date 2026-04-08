<?php
include '../includes/db.php';
if (!isset($pdo) && isset($conn)) { $pdo = $conn; }

// Lấy danh sách sản phẩm để người dùng chọn (hiển thị ID kèm tên cho dễ chọn nhưng lưu ID)
try {
    $products = $pdo->query("SELECT id, product_name FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $products = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $file = $_FILES['image'];

    // Kiểm tra nếu có file được chọn
    if (isset($file) && $file['error'] === 0) {
        // KIỂM TRA ĐỊNH DẠNG FILE
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $max_file_size = 5 * 1024 * 1024; // 5MB
        $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $file_mime = mime_content_type($file['tmp_name']);
        $file_size = $file['size'];
        
        // Kiểm tra kích thước
        if ($file_size > $max_file_size) {
            $error = "File size must not exceed 5MB. Current: " . round($file_size / 1024 / 1024, 2) . "MB";
        }
        // Kiểm tra phần mở rộng
        elseif (!in_array($file_extension, $allowed_extensions)) {
            $error = "Invalid file format. Only JPG, PNG, GIF, WebP are allowed.";
        }
        // Kiểm tra MIME type
        elseif (!in_array($file_mime, $allowed_mimes)) {
            $error = "Invalid file type. Please upload a valid image file.";
        }
        else {
        // Lấy tên sản phẩm để tạo tên file mô tả
        $prod_stmt = $pdo->prepare("SELECT product_name FROM products WHERE id = ?");
        if (!$prod_stmt) {
            $error = "Database prepare error.";
        } else {
            $prod_stmt->execute([$product_id]);
            $prod = $prod_stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$prod) {
                $error = "Product not found.";
            } else {
                $base_name = preg_replace('/[^a-zA-Z0-9_]/', '', str_replace(' ', '_', strtolower($prod['product_name'])));
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                
                // Đường dẫn thư mục upload
                $target_dir = "../../uploads/products/";
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                
                // Tạo tên file duy nhất với hậu tố chữ cái nếu cần
                $counter = 1;
                $filename = $base_name . '.' . $extension;
                $stmt_check = $pdo->prepare("SELECT id FROM product_images WHERE filename = ? AND product_id = ?");
                if ($stmt_check) {
                    $stmt_check->execute([$filename, $product_id]);
                    $exists = $stmt_check->fetch();
                } else {
                    $exists = false;
                }
                while (file_exists($target_dir . $filename) || $exists) {
                    $filename = $base_name . '_' . chr(96 + $counter) . '.' . $extension;
                    $counter++;
                    if ($counter > 26) {
                        $filename = $base_name . '_' . uniqid() . '.' . $extension;
                        break;
                    }
                    if ($stmt_check) {
                        $stmt_check->execute([$filename, $product_id]);
                        $exists = $stmt_check->fetch();
                    } else {
                        $exists = false;
                    }
                }
                
                $target_file = $target_dir . $filename;

                if (move_uploaded_file($file['tmp_name'], $target_file)) {
                    // Lưu vào database (Chỉ lưu product_id và filename, không có status)
                    try {
                        $sql = "INSERT INTO product_images (product_id, filename) VALUES (?, ?)";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute([$product_id, $filename]);
                        
                        header("Location: index.php");
                        exit;
                    } catch (PDOException $e) {
                        $error = "Lỗi lưu Database: " . $e->getMessage();
                    }
                } else {
                    $error = "Lỗi khi tải file lên thư mục.";
                }
            }
        }
    } else {
        if ($file['error'] !== UPLOAD_ERR_NO_FILE) {
            $error = "File upload error: " . $file['error'];
        } else {
            $error = "Please select an image file.";
        }
}

include '../includes/header.php';
?>

<div class="container mt-5">
    <div class="card mx-auto shadow-sm" style="max-width: 500px; border-top: 4px solid #000;">
        <div class="card-body p-4">
            <h4 class="mb-4 text-uppercase fw-bold text-center">Add Product Image</h4>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger small"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-bold small">SELECT PRODUCT (ID)</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">-- Choose Product ID --</option>
                        <?php foreach ($products as $p): ?>
                            <option value="<?= $p['id'] ?>">
                                ID: <?= $p['id'] ?> - <?= htmlspecialchars($p['product_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text" style="font-size: 0.75rem;">This image will be linked to the Product ID selected above.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small">CHOOSE IMAGE FILE</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-dark fw-bold">UPLOAD IMAGE</button>
                    <a href="index.php" class="btn btn-light border text-muted">BACK TO LIST</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>