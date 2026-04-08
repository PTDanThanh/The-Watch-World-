<?php
include '../includes/db.php';

// FIX: Đồng bộ kết nối PDO
if (!isset($pdo) && isset($conn)) {
    $pdo = $conn;
}

// Lấy danh sách khách hàng (Dùng PDO chuẩn thay vì db_get_all nếu hàm đó chưa định nghĩa)
try {
    $users = $pdo->query('SELECT id, first_name, last_name FROM users ORDER BY first_name ASC')->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $users = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nhận dữ liệu từ Form
    $code           = $_POST['code'];
    $code_id        = $_POST['code_id'];
    $payment        = $_POST['payment'];
    $status         = $_POST['status'];
    $note           = $_POST['note'];
    $user_id        = $_POST['user_id'];
    $address        = $_POST['address'];
    $phone          = $_POST['phone'];
    $vat            = floatval($_POST['VAT']);
    $subtotal       = floatval($_POST['subtotal']);
    $shipping_fee   = floatval($_POST['shipping_fee']);
    
    // Tính toán Total
    $total = $subtotal + $shipping_fee + ($subtotal * $vat / 100);

    // Câu lệnh SQL với đầy đủ các thuộc tính theo Database của bạn
    $sql = "INSERT INTO orders (
                code, code_id, payment, status, note, 
                created_date, updated_date, user_id, 
                address, phone, VAT, subtotal, shipping_fee, total
            ) VALUES (?, ?, ?, ?, ?, NOW(), NOW(), ?, ?, ?, ?, ?, ?, ?)";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $code, $code_id, $payment, $status, $note,
            $user_id, $address, $phone, $vat, $subtotal, $shipping_fee, $total
        ]);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        die("Lỗi khi lưu đơn hàng: " . $e->getMessage());
    }
}

include '../includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="card p-4 mx-auto shadow-sm" style="max-width: 900px; border-radius: 0; border-top: 4px solid #000;">
        <h4 class="mb-4 text-center text-uppercase fw-bold" style="letter-spacing: 2px;">Add New Order</h4>
        
        <form method="POST">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">ORDER CODE</label>
                    <input type="text" name="code" class="form-control" placeholder="e.g. ORD123" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">CODE ID (VOUCHER)</label>
                    <input type="text" name="code_id" class="form-control" placeholder="Optional">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">STATUS</label>
                    <select name="status" class="form-select" required>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold small text-muted">CUSTOMER</label>
                    <select name="user_id" class="form-select" required>
                        <option value="">Select customer</option>
                        <?php foreach ($users as $u): ?>
                            <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold small text-muted">PAYMENT METHOD</label>
                    <select name="payment" class="form-select" required>
                        <option value="Banking">Banking</option>
                        <option value="COD">Cash on Delivery (COD)</option>
                        <option value="Credit Card">Credit Card</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">PHONE</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-bold small text-muted">SHIPPING ADDRESS</label>
                    <textarea name="address" class="form-control" rows="1" required></textarea>
                </div>
            </div>

            <div class="row mb-3 p-3 bg-light rounded border mx-0">
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">SUBTOTAL ($)</label>
                    <input type="number" step="0.01" name="subtotal" class="form-control" value="0.00" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">VAT (%)</label>
                    <input type="number" step="0.1" name="VAT" class="form-control" value="0.0" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">SHIPPING FEE ($)</label>
                    <input type="number" step="0.01" name="shipping_fee" class="form-control" value="0.00" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small text-muted">ORDER NOTE</label>
                <textarea name="note" class="form-control" rows="2" placeholder="Customer instructions..."></textarea>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-dark fw-bold py-2">SAVE ORDER</button>
                <a href="index.php" class="btn btn-outline-secondary">BACK TO LIST</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>