<?php
require_once '../../config.php';
if (isset($_GET['id'])) {
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}
header("Location: index.php");
exit();