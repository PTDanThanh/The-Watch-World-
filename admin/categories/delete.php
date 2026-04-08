<?php
require_once '../../config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Ghi chú: Lệnh này sẽ xóa hãng. 
    // Nếu bạn có ràng buộc ON DELETE CASCADE trong SQL, nó cũng sẽ xóa sạch sản phẩm thuộc hãng này.
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit();
?>