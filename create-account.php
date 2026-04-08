<?php 
require_once 'config.php'; 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";
$success = "";

// XỬ LÝ KHI NGƯỜI DÙNG BẤM NÚT ĐĂNG KÝ
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_register'])) {
    $fname    = trim($_POST['first_name'] ?? '');
    $lname    = trim($_POST['last_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $agree    = isset($_POST['agree']) ? 1 : 0;
    
    // Kiểm tra xem người dùng có nhập đủ thông tin không
    if (empty($fname)) {
        $error = "Please enter your first name.";
    } elseif (empty($lname)) {
        $error = "Please enter your last name.";
    } elseif (empty($email)) {
        $error = "Please enter your email address.";
    } elseif (empty($phone)) {
        $error = "Please enter your phone number.";
    } elseif (empty($address)) {
        $error = "Please enter your full address.";
    } elseif (empty($password)) {
        $error = "Please enter a password.";
    } elseif (!$agree) {
        $error = "You must agree to the terms and conditions.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        // 1. Kiểm tra xem Email đã tồn tại trong hệ thống chưa
        try {
            $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $check_stmt->execute([$email]);
            
            if ($check_stmt->rowCount() > 0) {
                $error = "This email is already in use. Please choose a different email or log in.";
            } else {
                // 2. Nếu email chưa tồn tại -> Mã hóa mật khẩu và Lưu vào Database
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Mặc định role của người đăng ký ngoài trang chủ là 'customer'
            $role = 'customer'; 
            
            $insert_sql = "INSERT INTO users (email, phone, first_name, last_name, address, password, role) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            
            if ($insert_stmt->execute([$email, $phone, $fname, $lname, $address, $hashed_password, $role])) {
                $success = "Create account successfully! You can now log in.";
                // Chuyển hướng sau 2 giây để user kịp đọc thông báo
                header("refresh:2;url=login.php"); 
            } else {
                $error = "An error occurred during registration. Please try again.";
            }
        }
    } catch (PDOException $e) {
        $error = "System error: " . $e->getMessage();
    }
}
}
?>

<?php include 'header.php'; ?>

<style>
/* KẾT THỪA BỘ CSS LUXURY TỪ TRANG ĐĂNG NHẬP (Đảm bảo nhất quán 100%) */
html,
body {
    max-width: 100%;
    overflow-x: hidden;
}

*,
*::before,
*::after {
    box-sizing: border-box;
}

.luxury-login-section {
    padding: 80px 15px;
    background-color: #f8f9fa;
    display: flex;
    justify-content: center;
}

.luxury-login-box {
    background: #ffffff;
    width: 100%;
    max-width: 550px;
    /* Hộp đăng ký rộng hơn hộp đăng nhập một chút vì có 2 cột */
    padding: 50px 40px;
}

.luxury-login-title {
    text-align: center;
    font-size: 1.5rem;
    color: #4B2E2B;
    text-transform: uppercase;
    letter-spacing: 4px;
    margin-bottom: 35px;
    font-weight: 500;
    margin-top: 15px;
}

/* CSS Riêng cho dạng lưới (Grid) của Form Đăng ký */
.form-grid-2-cols {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

/* Trên điện thoại thì chuyển về 1 cột */
@media (max-width: 500px) {
    .form-grid-2-cols {
        grid-template-columns: 1fr;
        gap: 0;
    }
}

.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: block;
    font-size: 0.75rem;
    color: #777;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 10px;
}

.form-control {
    width: 100%;
    padding: 14px 15px;
    border: 1px solid #ddd;
    background: transparent;
    font-size: 0.95rem;
    border-radius: 0;
    box-sizing: border-box;
    transition: border-color 0.4s ease;
}

.form-control:focus {
    outline: none;
    border-color: #4B2E2B;
}

.btn-luxury-submit {
    width: 100%;
    background-color: #4B2E2B;
    color: #EADBC8;
    border: 1px solid #4B2E2B;
    padding: 15px;
    font-size: 0.85rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 2px;
    cursor: pointer;
    transition: all 0.4s ease-in-out;
    margin-top: 10px;
}

.btn-luxury-submit:hover {
    background-color: #ffffff;
    color: #4B2E2B;
}

.register-link {
    text-align: center;
    margin-top: 30px;
    font-size: 0.85rem;
    color: #888;
}

.register-link a {
    color: #4B2E2B;
    font-weight: 600;
    text-decoration: none;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-left: 5px;
    border-bottom: 1px solid #4B2E2B;
    padding-bottom: 2px;
}

.error-msg {
    background-color: #fff2f2;
    color: #cc0000;
    border-left: 3px solid #cc0000;
    padding: 12px 15px;
    font-size: 0.85rem;
    margin-bottom: 25px;
}

.success-msg {
    background-color: #f2fff2;
    color: #008000;
    border-left: 3px solid #008000;
    padding: 12px 15px;
    font-size: 0.85rem;
    margin-bottom: 25px;
}
</style>

<section class="luxury-login-section">
    <div class="luxury-login-box">
        <h2 class="luxury-login-title">Create Account</h2>

        <?php if($error): ?>
        <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if($success): ?>
        <div class="success-msg"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="create-account.php" method="POST">
            <div class="form-grid-2-cols">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="fname" class="form-label">First Name *</label>
                    <input type="text" id="fname" name="first_name" class="form-control" placeholder="First Name"
                        required>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="lname" class="form-label">Last Name *</label>
                    <input type="text" id="lname" name="last_name" class="form-control" placeholder="Last Name"
                        required>
                </div>
            </div>

            <div class="form-grid-2-cols">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="email" class="form-label">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="user@gmail.com"
                        required>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="phone" class="form-label">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="Enter your phone"
                        required>
                </div>
            </div>

            <div class="form-group">
                <label for="address" class="form-label">Full Address *</label>
                <input type="text" id="address" name="address" class="form-control"
                    placeholder="House number, street name, city..." required>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password *</label>
                <input type="password" id="password" name="password" class="form-control"
                    placeholder="Create a strong password" minlength="6" required>
            </div>

            <div style="font-size: 0.8rem; color: #888; margin-bottom: 25px;">
                <input type="checkbox" id="agree" required style="margin-right: 5px; cursor: pointer;">
                <label for="agree" style="cursor: pointer;">I agree to all terms and conditions of The Watch
                    World.</label>
            </div>

            <button type="submit" name="btn_register" class="btn-luxury-submit">
                Create Account
            </button>

            <div class="register-link">
                Already have an account?
                <a href="login.php">Sign In</a>
            </div>
        </form>
    </div>
</section>

<?php include 'footer.php'; ?>