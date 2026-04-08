<?php
include '../includes/db.php';
if (!isset($pdo) && isset($conn)) {
    $pdo = $conn;
}

if (empty($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];
$order = db_get_one('SELECT * FROM orders WHERE id = ?', [$id]);
if (!$order) {
    header('Location: index.php');
    exit;
}

$users = db_get_all('SELECT id, first_name, last_name FROM users ORDER BY first_name ASC');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vat = floatval($_POST['VAT']);
    $subtotal = floatval($_POST['subtotal']);
    $shipping_fee = floatval($_POST['shipping_fee']);
    $total = $subtotal + $vat + $shipping_fee;

    $sql = 'UPDATE orders SET code_id = ?, payment = ?, note = ?, updated_date = NOW(), user_id = ?, address = ?, phone = ?, VAT = ?, subtotal = ?, shipping_fee = ?, total = ? WHERE id = ?';
    db_execute($sql, [
        $_POST['code_id'],
        $_POST['payment'],
        $_POST['note'],
        $_POST['user_id'],
        $_POST['address'],
        $_POST['phone'],
        $vat,
        $subtotal,
        $shipping_fee,
        $total,
        $id
    ]);

    header('Location: index.php');
    exit;
}

include '../includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="card p-4 mx-auto shadow-sm" style="max-width: 900px; border-radius: 0;">
        <h4 class="mb-4 text-center text-uppercase fw-bold" style="letter-spacing: 2px;">Edit Order</h4>
        <form method="POST">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Order Code</label>
                    <input type="text" name="code_id" class="form-control" value="<?= htmlspecialchars($order['code_id']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Customer</label>
                    <select name="user_id" class="form-select" required>
                        <?php foreach ($users as $u): ?>
                            <option value="<?= $u['id'] ?>" <?= $order['user_id'] == $u['id'] ? 'selected' : '' ?>><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Payment</label>
                    <input type="text" name="payment" class="form-control" value="<?= htmlspecialchars($order['payment']) ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($order['phone']) ?>" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2" required><?= htmlspecialchars($order['address']) ?></textarea>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Subtotal</label>
                    <input type="number" step="0.01" name="subtotal" class="form-control" value="<?= htmlspecialchars($order['subtotal']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">VAT</label>
                    <input type="number" step="0.01" name="VAT" class="form-control" value="<?= htmlspecialchars($order['VAT']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Shipping Fee</label>
                    <input type="number" step="0.01" name="shipping_fee" class="form-control" value="<?= htmlspecialchars($order['shipping_fee']) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Note</label>
                <textarea name="note" class="form-control" rows="2"><?= htmlspecialchars($order['note']) ?></textarea>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-dark">Update Order</button>
                <a href="index.php" class="btn btn-light border">Back to list</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
