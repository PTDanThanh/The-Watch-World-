<?php 
require_once 'config.php'; 

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $error = "Error: This email is not registered!";
        } else {
            // Kiểm tra mật khẩu (support cả md5 cũ và bcrypt mới)
            $db_password = trim($user['password']); // Trim khoảng trắng
            $password_valid = false;

            // Thử bcrypt trước (password mới)
            if (password_verify($password, $db_password)) {
                $password_valid = true;
            }
            // Fallback md5 (password cũ)
            elseif (md5($password) === $db_password) {
                $password_valid = true;
            }

            if ($password_valid) {
                // Xóa giỏ hàng cũ khi có đăng nhập mới
                if (isset($_SESSION['cart'])) {
                    unset($_SESSION['cart']);
                }

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['user_login'] = $user['first_name'];

                if ($user['role'] == 'admin') {
                    header("Location: admin/index.php");
                } else {
                    header("Location: index.php");
                }
                exit();
            } else {
                $error = "Wrong password! Please try again.";
            }
        }
    } catch (PDOException $e) {
        $error = "Error occurred: " . $e->getMessage();
    }
}
?>
<?php include 'header.php'; ?>

<style>
/* FIX TRIỆT ĐỂ THANH CUỘN NGANG VÀ LỖI TRÀN VIỀN */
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

/* BỘ CSS LUXURY DÀNH RIÊNG CHO FORM ĐĂNG NHẬP */
.luxury-login-section {
    display: flex;
    justify-content: center;
    /* Căn giữa theo chiều ngang */
    align-items: center;
    /* Căn giữa theo chiều dọc */
    min-height: 100vh;
    /* Chiều cao bằng 100% màn hình thiết bị */
    background-color: #f8f9fa;
    /* Màu nền tùy chọn */
}

.luxury-login-box {
    text-align: center;
    /* Căn chữ bên trong box vào giữa */
    width: 100%;
    max-width: 400px;
    /* Độ rộng tối đa của form */
}

.luxury-login-title {
    text-align: center;
    font-size: 1.5rem;
    color: #4B2E2B;
    text-transform: uppercase;
    letter-spacing: 4px;
    margin-bottom: 35px;
    font-weight: 500;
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
    margin-bottom: 8px;
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    background: transparent;
    font-size: 0.95rem;
    border-radius: 0;
    transition: border-color 0.4s ease;
}

.form-control:focus {
    outline: none;
    border-color: #4B2E2B;
}

.luxury-form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.85rem;
    margin-bottom: 25px;
    color: #666;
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
}

.btn-luxury-submit:hover {
    background-color: #ffffff;
    color: #4B2E2B;
}

.register-link {
    text-align: center;
    margin-top: 25px;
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

.form-label {
    display: block;
    font-size: 0.75rem;
    color: #777;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
    text-align: left;
}
</style>

<section class="luxury-login-section ">
    <div class="luxury-login-box">
        <h2 class="luxury-login-title ">Login</h2>

        <?php if($error): ?>
        <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="email" class="form-label ">Email Address </label>
                <input type="email" id="email" name="email" class="form-control" placeholder="user@example.com"
                    required>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password </label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Password"
                    required>
            </div>

            <div class="luxury-form-options">
                <label><input type="checkbox" name="remember" disabled> Remember me </label>
                <a href="create-account.php" class="text-muted"></a>
            </div>

            <button type="submit" name="btn_login" class="btn-luxury-submit">Log In</button>

            <div class="register-link">
                Don't have an account? <a href="create-account.php">Register</a>
            </div>
        </form>
    </div>
</section>

<?php include 'footer.php'; ?>