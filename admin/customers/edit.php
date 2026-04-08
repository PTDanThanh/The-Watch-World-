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
$customer = db_get_one('SELECT * FROM users WHERE id = ?', [$id]);
if (!$customer) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = 'UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, address = ?, role = ? WHERE id = ?';
    db_execute($sql, [
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['address'],
        $_POST['role'],
        $id
    ]);

    if (!empty($_POST['password'])) {
        db_execute('UPDATE users SET password = ? WHERE id = ?', [password_hash($_POST['password'], PASSWORD_DEFAULT), $id]);
    }

    header('Location: index.php');
    exit;
}

include '../includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="card p-4 mx-auto shadow-sm" style="max-width: 800px; border-radius: 0;">
        <h4 class="mb-4 text-center text-uppercase fw-bold" style="letter-spacing: 2px;">Edit Customer</h4>
        <form method="POST">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" value="<?= htmlspecialchars($customer['first_name']) ?>" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" value="<?= htmlspecialchars($customer['last_name']) ?>" class="form-control" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($customer['email']) ?>" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($customer['phone']) ?>" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($customer['address']) ?></textarea>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="customer" <?= $customer['role']==='customer' ? 'selected' : '' ?>>Customer</option>
                        <option value="admin" <?= $customer['role']==='admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Password (leave blank để giữ nguyên)</label>
                    <input type="password" name="password" class="form-control">
                </div>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-dark">Update Customer</button>
                <a href="index.php" class="btn btn-light border">Back to list</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
