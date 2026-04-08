<?php
/**
 * FILE KẾT NỐI VÀ XỬ LÝ DATABASE - THE WATCH WORLD
 */

// SỬA LỖI ĐƯỜNG DẪN: Lùi 2 cấp từ admin/includes để ra thư mục gốc
$config_path = __DIR__ . '/../../config.php';

if (file_exists($config_path)) {
    require_once $config_path;
} else {
    // Nếu vẫn lỗi, dùng đường dẫn tương đối trực tiếp (phòng hờ)
    require_once '../../config.php';
}

/**
 * BỘ HÀM XỬ LÝ DATABASE (CRUD)
 * Sử dụng biến $conn từ file config.php
 */

// Hàm thực thi câu lệnh SQL (INSERT, UPDATE, DELETE)
function db_execute($sql, $params = []) {
    global $conn; 
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return true;
    } catch (PDOException $e) {
        die("Lỗi thực thi SQL: " . $e->getMessage());
    }
}

// Hàm lấy nhiều dòng dữ liệu (Trang danh sách)
function db_get_all($sql, $params = []) {
    global $conn;
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Lỗi lấy dữ liệu: " . $e->getMessage());
    }
}

// Hàm lấy 1 dòng dữ liệu (Trang chi tiết hoặc Sửa)
function db_get_one($sql, $params = []) {
    global $conn;
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Lỗi lấy dữ liệu chi tiết: " . $e->getMessage());
    }
}

// ==========================================
// CÁC HÀM TIỆN ÍCH RIÊNG CHO DỰ ÁN ĐỒNG HỒ
// ==========================================

// Hàm định dạng giá tiền (Ví dụ: 35000 -> $35,000.00)
if (!function_exists('format_price')) {
    function format_price($price) {
        return "$" . number_format($price, 2, '.', ',');
    }
}

// Hàm hiển thị trạng thái kho hàng
if (!function_exists('get_stock_status')) {
    function get_stock_status($stock_quantity) {
        if ($stock_quantity <= 0) {
            return '<span class="badge bg-danger">Out of Stock</span>';
        } elseif ($stock_quantity <= 3) {
            return '<span class="badge bg-warning text-dark">Low Stock (' . $stock_quantity . ')</span>';
        } else {
            return '<span class="badge bg-success">In Stock</span>';
        }
    }
}
?>