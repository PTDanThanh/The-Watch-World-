<?php
include '../includes/db.php';
if (!isset($pdo) && isset($conn)) { $pdo = $conn; }

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Tìm tên file để xóa trong thư mục
    $stmt = $pdo->prepare("SELECT filename FROM product_images WHERE id = ?");
    $stmt->execute([$id]);
    $img = $stmt->fetch();

    if ($img) {
        $file_path = "../../uploads/products/" . $img['filename'];
        if (file_exists($file_path)) {
            unlink($file_path); // Xóa file thật
        }

        // 2. Xóa trong database
        $pdo->prepare("DELETE FROM product_images WHERE id = ?")->execute([$id]);
    }
}

header("Location: index.php");
exit;