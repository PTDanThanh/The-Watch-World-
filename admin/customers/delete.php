<?php
include '../includes/db.php';
if (!isset($pdo) && isset($conn)) {
    $pdo = $conn;
}

if (!empty($_GET['id'])) {
    $id = (int)$_GET['id'];
    db_execute('DELETE FROM users WHERE id = ?', [$id]);
}

header('Location: index.php');
exit;
