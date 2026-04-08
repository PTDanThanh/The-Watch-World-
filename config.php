<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('DB_HOST')) {
    define('DB_HOST', 'localhost');
}
if (!defined('DB_USER')) {
    define('DB_USER', 'root');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', '');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', 'the_watch_world');
}
if (!defined('APP_URL')) {
    define('APP_URL', 'http://localhost/TheWatchWorld');
}

try {
    // 2. Chuỗi kết nối PDO chuẩn
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $conn = new PDO($dsn, DB_USER, DB_PASS);
    
    // 3. Thiết lập chế độ báo lỗi
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Nếu chạy đến đây mà không die, nghĩa là kết nối ĐÃ THÀNH CÔNG
} catch (PDOException $e) {
    // Nếu kết nối lỗi, nó sẽ hiện lý do ở đây
    die("❌ Connection Failed: " . $e->getMessage());
}
?>