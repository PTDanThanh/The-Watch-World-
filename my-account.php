<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php'; 

// 1. KIỂM TRA ĐĂNG NHẬP
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. LẤY CHI TIẾT USER TỪ DATABASE (Bao gồm phone, address, role, created_at)
try {
    $query = "SELECT *, CONCAT(first_name, ' ', last_name) as full_name FROM users WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        session_destroy();
        header("Location: login.php");
        exit();
    }
} catch (PDOException $e) {
    die("Lỗi kết nối dữ hiệu: " . $e->getMessage());
}

// 3. THỐNG KÊ ĐƠN HÀNG
$order_count = 0;
$total_spent = 0;
if ($user['role'] !== 'admin') {
    try {
        $stat_query = "SELECT COUNT(*) as total_orders, SUM(total) as total_money FROM orders WHERE user_id = ?";
        $stmt_stat = $conn->prepare($stat_query);
        $stmt_stat->execute([$user_id]);
        $stats = $stmt_stat->fetch(PDO::FETCH_ASSOC);
        $order_count = $stats['total_orders'] ?? 0;
        $total_spent = $stats['total_money'] ?? 0;
    } catch (PDOException $e) {
        $order_count = 0;
        $total_spent = 0;
    }
}

include 'header.php'; 
?>

<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Montserrat:wght@300&display=swap"
        rel="stylesheet" />
</head>

<style>
:root {
    --gold-gold: #b38b59;
    --dark-bg: #1a1a1a;
    --soft-gray: #f9f9f9;
}

body {
    background-color: #ffff;
    font-family: 'Montserrat', sans-serif;
}

.account-wrapper {
    margin-top: 150px;
    margin-bottom: 80px;
}

/* Sidebar Styling */
.sidebar-card {
    border: none;
    border-radius: 0;
    background: #fff;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.profile-header {
    padding: 40px 20px;
    background: var(--dark-bg);
    color: #fff;
    text-align: center;
}

.avatar-main {
    width: 85px;
    height: 85px;
    background: var(--gold-gold);
    border: 3px solid rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 2rem;
    font-family: 'Playfair Display', serif;
    color: white;
    margin: 0 auto 15px;
}

.nav-menu .list-group-item {
    border: none;
    padding: 15px 25px;
    font-size: 0.85rem;
    font-weight: 500;
    letter-spacing: 0.5px;
    color: #555;
    transition: 0.3s;
    text-decoration: none;
}

.nav-menu .list-group-item.active {
    color: var(--gold-gold) !important;
    border-left: 4px solid var(--gold-gold);
    background: transparent;
}

.nav-menu .list-group-item:hover:not(.active) {
    background: var(--soft-gray);
    color: var(--gold-gold);
    padding-left: 35px;
}

/* Dashboard Content */
.dashboard-card {
    border: none;
    border-radius: 0;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    background: #fff;
}

.stat-box {
    padding: 25px;
    border: 1px solid #eee;
    transition: 0.3s;
    background: #fff;
}

.stat-box:hover {
    border-color: var(--gold-gold);
}

/* Account Details Grid */
.customer-info-section {
    background: #fcfcfc;
    border: 1px solid #efefef;
    padding: 25px;
}

.info-label {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #999;
    display: block;
    margin-bottom: 2px;
}

.info-value {
    font-weight: 600;
    color: #333;
    display: block;
    font-size: 0.95rem;
}
</style>

<div class="container account-wrapper">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="card sidebar-card h-100">
                <div class="profile-header">
                    <div class="avatar-main">
                        <?php echo strtoupper(substr($user['first_name'] ?? 'U', 0, 1)); ?>
                    </div>
                    <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($user['full_name']); ?></h5>
                    <p class="small opacity-75 mb-0"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                <div class="list-group nav-menu py-3">
                    <a href="my-account.php" class="list-group-item active">
                        <i class="fas fa-th-large me-3"></i> DASHBOARD
                    </a>

                    <?php if($user['role'] !== 'admin'): ?>
                    <a href="orders.php" class="list-group-item">
                        <i class="fas fa-shopping-bag me-3"></i> MY ORDERS
                    </a>
                    <?php endif; ?>

                    <?php if($user['role'] === 'admin'): ?>
                    <a href="admin/index.php" class="list-group-item text-primary fw-bold">
                        <i class="fas fa-user-shield me-3"></i> ADMIN PANEL
                    </a>
                    <?php endif; ?>

                    <hr class="mx-4 my-2 opacity-10">
                    <a href="login.php" class="list-group-item text-danger">
                        <i class="fas fa-sign-out-alt me-3"></i> LOG OUT
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="card dashboard-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Overview</h4>
                    <span class="text-muted small">Welcome back,
                        <strong><?php echo htmlspecialchars($user['first_name']); ?></strong></span>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="stat-box text-center">
                            <span class="text-muted small d-block mb-2 text-uppercase">Total Orders</span>
                            <h2 class="fw-bold mb-0"><?php echo $order_count; ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-box text-center">
                            <span class="text-muted small d-block mb-2 text-uppercase">Total Spent</span>
                            <h2 class="fw-bold mb-0">$<?php echo number_format($total_spent, 2); ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-box text-center">
                            <span class="text-muted small d-block mb-2 text-uppercase">Member Since</span>
                            <h2 class="fw-bold mb-0" style="font-size: 1.4rem;">
                                <?php echo (!empty($user['created_at'])) ? date('M Y', strtotime($user['created_at'])) : 'Mar 2026'; ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="customer-info-section rounded">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0"><i class="fas fa-user-circle me-2 text-gold"></i> Account Details</h5>
                        <div id="editActions">
                            <button type="button" class="btn btn-sm btn-dark px-3" style="font-size: 0.7rem;"
                                onclick="enableEditMode()">
                                <i class="fas fa-edit me-1"></i>EDIT
                            </button>
                        </div>
                    </div>

                    <!-- VIEW MODE -->
                    <div id="viewMode" class="row g-4">
                        <div class="col-md-6">
                            <span class="info-label">Full Name</span>
                            <span class="info-value"
                                id="viewFullName"><?php echo htmlspecialchars($user['full_name']); ?></span>
                        </div>
                        <div class="col-md-6">
                            <span class="info-label">Email Address</span>
                            <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span>
                        </div>
                        <div class="col-md-6">
                            <span class="info-label">Phone Number</span>
                            <span class="info-value"
                                id="viewPhone"><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></span>
                        </div>
                        <div class="col-md-6">
                            <span class="info-label">Role</span>
                            <span
                                class="info-value text-uppercase small text-primary"><?php echo htmlspecialchars($user['role']); ?></span>
                        </div>
                        <div class="col-12">
                            <hr class="my-2 opacity-5">
                            <span class="info-label">Default Shipping Address</span>
                            <span class="info-value">
                                <i class="fas fa-map-marker-alt me-2 text-muted"></i>
                                <span
                                    id="viewAddress"><?php echo htmlspecialchars($user['address'] ?? 'No address found in your profile.'); ?></span>
                            </span>
                        </div>
                    </div>

                    <!-- EDIT MODE -->
                    <form id="editMode" style="display: none;" class="row g-4">
                        <div class="col-md-6">
                            <label for="editFirstName" class="form-label info-label">First Name</label>
                            <input type="text" class="form-control" id="editFirstName" name="first_name"
                                value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editLastName" class="form-label info-label">Last Name</label>
                            <input type="text" class="form-control" id="editLastName" name="last_name"
                                value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editEmail" class="form-label info-label">Email Address</label>
                            <input type="email" class="form-control" id="editEmail" name="email"
                                value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editPhone" class="form-label info-label">Phone Number</label>
                            <input type="tel" class="form-control" id="editPhone" name="phone"
                                value="<?php echo htmlspecialchars($user['phone']); ?>">
                        </div>
                        <div class="col-12">
                            <label for="editAddress" class="form-label info-label">Shipping Address</label>
                            <textarea class="form-control" id="editAddress" name="address"
                                rows="3"><?php echo htmlspecialchars($user['address']); ?></textarea>
                        </div>
                        <div class="col-12">
                            <hr class="my-2 opacity-5">
                            <label for="editPassword" class="form-label info-label">New Password (Leave blank to keep
                                current)</label>
                            <input type="password" class="form-control" id="editPassword" name="password"
                                placeholder="Enter new password or leave blank">
                        </div>
                        <div class="col-12">
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-dark px-4" style="font-size: 0.7rem;"
                                    onclick="saveChanges()">
                                    <i class="fas fa-check me-2"></i>SAVE
                                </button>
                                <button type="button" class="btn btn-sm btn-dark px-4" style="font-size: 0.7rem;"
                                    onclick="cancelEdit()">
                                    <i class="fas fa-times me-2"></i>CANCEL
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Success/Error Messages -->
                <div id="messageAlert"></div>
            </div>
        </div>
    </div>
</div>

<script>
const userId = <?php echo json_encode($user_id); ?>;

function enableEditMode() {
    document.getElementById('viewMode').style.display = 'none';
    document.getElementById('editMode').style.display = 'block';
}

function cancelEdit() {
    document.getElementById('editMode').style.display = 'none';
    document.getElementById('viewMode').style.display = 'block';
    document.getElementById('messageAlert').innerHTML = '';
}

function saveChanges() {
    const formData = new FormData();
    formData.append('action', 'update_profile');
    formData.append('first_name', document.getElementById('editFirstName').value.trim());
    formData.append('last_name', document.getElementById('editLastName').value.trim());
    formData.append('email', document.getElementById('editEmail').value.trim());
    formData.append('phone', document.getElementById('editPhone').value.trim());
    formData.append('address', document.getElementById('editAddress').value.trim());
    formData.append('password', document.getElementById('editPassword').value);

    // Validation
    if (!formData.get('first_name') || !formData.get('last_name')) {
        showAlert('First and last name are required', 'danger');
        return;
    }

    if (!formData.get('email')) {
        showAlert('Email is required', 'danger');
        return;
    }

    fetch('api/update-profile.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert(data.message, 'success');
                // Update display values
                document.getElementById('viewFullName').textContent =
                    formData.get('first_name') + ' ' + formData.get('last_name');
                document.getElementById('viewPhone').textContent =
                    formData.get('phone') || 'Not provided';
                document.getElementById('viewAddress').textContent =
                    formData.get('address') || 'No address found in your profile.';

                // Return to view mode
                setTimeout(() => {
                    cancelEdit();
                }, 1500);
            } else {
                showAlert(data.message || 'Error updating profile', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred while saving changes', 'danger');
        });
}

function showAlert(message, type) {
    const alertDiv = document.getElementById('messageAlert');
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    alertDiv.innerHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show mt-3" role="alert">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        alertDiv.innerHTML = '';
    }, 5000);
}
</script>

<?php include 'footer.php'; ?>