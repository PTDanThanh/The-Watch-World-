<?php
/**
 * 1. Include Database connection
 * Chú ý: File này nằm trong admin/categories/ nên lùi 1 cấp để vào includes
 */
include '../includes/db.php'; 

/**
 * FIX LOGIC: Ensure $pdo variable is defined
 * Nếu file db.php của bạn đặt tên là $conn, đoạn này sẽ tự động gán sang $pdo
 */
if (!isset($pdo) && isset($conn)) {
    $pdo = $conn;
}

$error_message = null;

/**
 * 2. Handle Form Submission
 * Xử lý khi người dùng nhấn nút Save
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_name = isset($_POST['category_name']) ? trim($_POST['category_name']) : ''; 
    
    if (!empty($category_name)) {
        try {
            if ($pdo) {
                // Chuẩn bị câu lệnh INSERT vào bảng categories
                $sql = "INSERT INTO categories (category_name) VALUES (?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$category_name]);
                
                // Lưu thành công, quay về trang danh sách
                header("Location: index.php");
                exit();
            } else {
                $error_message = "Connection error: Variable \$pdo not found in db.php";
            }
        } catch (PDOException $e) {
            $error_message = "Database Error: " . $e->getMessage();
        }
    } else {
        $error_message = "Please enter a category name.";
    }
}

/**
 * 3. Include Layout Header
 */
include '../includes/header.php'; 
?>

<div class="container-fluid px-4">
    <div class="card mx-auto shadow-sm border-0 rounded-0" 
         style="max-width: 600px; margin-top: 80px; border-top: 4px solid #4B2E2B !important;">
        
        <div class="card-body p-5">
            <h4 class="mb-4 text-center fw-light text-uppercase" 
                style="letter-spacing: 2px; color: #4B2E2B;">
                Add New Collection
            </h4>
            
            <p class="text-center text-muted small mb-5">
                Register a new luxury watch brand or category in your system.
            </p>
            
            <?php if ($error_message): ?>
                <div class="alert alert-danger border-0 rounded-0 small mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= $error_message ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted text-uppercase" 
                           style="letter-spacing: 1px;">
                        Category Name
                    </label>
                    <input type="text" 
                           name="category_name" 
                           class="form-control form-control-lg border-secondary-subtle luxury-input" 
                           placeholder="e.g. Vacheron Constantin" 
                           required>
                </div>
                
                <div class="d-grid gap-3 pt-2">
                    <button type="submit" class="btn btn-dark btn-lg shadow-sm luxury-button">
                        SAVE CATEGORY
                    </button>
                    <a href="index.php" class="btn btn-link text-muted text-decoration-none small">
                         Cancel and Return
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Custom Luxury Styles */
    .luxury-input {
        border-radius: 0 !important;
        font-size: 15px !important;
        padding: 12px !important;
    }
    .luxury-input:focus {
        border-color: #4B2E2B !important;
        box-shadow: none !important;
        background-color: #F8F5F4 !important;
    }
    .luxury-button {
        border-radius: 0 !important;
        font-size: 13px !important;
        letter-spacing: 2px !important;
        background-color: #4B2E2B !important;
        border: none !important;
    }
    .luxury-button:hover {
        background-color: #36211F !important;
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }
</style>

<?php 
/**
 * 4. Include Layout Footer
 */
include '../includes/footer.php'; 
?>