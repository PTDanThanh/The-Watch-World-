<?php
include '../includes/db.php';
if (!isset($pdo) && isset($conn)) {
    $pdo = $conn;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "INSERT INTO users (first_name, last_name, email, phone, address, role, password) VALUES (?, ?, ?, ?, ?, ?, ?);";
    $password = password_hash($_POST['password'] ?: '123456', PASSWORD_DEFAULT);
    db_execute($sql, [
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['address'],
        $_POST['role'] ?: 'customer',
        $password
    ]);
    header('Location: index.php');
    exit();
}

include '../includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="card p-4 mx-auto shadow-sm" style="max-width: 800px; border-radius: 0;">
        <h4 class="mb-4 text-center text-uppercase fw-bold" style="letter-spacing: 2px;">Add Customer</h4>
        <form method="POST">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2"></textarea>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="customer">Customer</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Default 123456">
                </div>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-dark">Save Customer</button>
                <a href="index.php" class="btn btn-light border">Back to list</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
