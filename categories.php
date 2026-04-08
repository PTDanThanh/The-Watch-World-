<?php
// 1. Kết nối database và Header
require_once 'config.php';
include "header.php";

// 2. Lấy ID danh mục từ URL (Ví dụ: category.php?id=2)
$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($category_id <= 0) {
    echo "<div class='container mt-5 pt-5'><div class='alert alert-warning'>Vui lòng chọn một danh mục sản phẩm hợp lệ.</div></div>";
    include "footer.php";
    exit;
}

try {
    // 3. Lấy thông tin tên danh mục
    $stmt_cat = $conn->prepare("SELECT category_name FROM categories WHERE id = ?");
    $stmt_cat->execute([$category_id]);
    $category = $stmt_cat->fetch(PDO::FETCH_ASSOC);

    if (!$category) {
        echo "<div class='container mt-5 pt-5'><div class='alert alert-danger'>Danh mục không tồn tại.</div></div>";
        include "footer.php";
        exit;
    }

    // 4. Truy vấn danh sách sản phẩm thuộc danh mục này kèm theo 1 ảnh đại diện
    $stmt_prod = $conn->prepare("
        SELECT p.*, (SELECT filename FROM product_images WHERE product_id = p.id LIMIT 1) as main_image 
        FROM products p 
        WHERE p.category_id = ?
        ORDER BY p.id DESC
    ");
    $stmt_prod->execute([$category_id]);
    $products = $stmt_prod->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}
?>

<div style="margin-top: 100px;"></div>

<nav class="navbar-category-header">
    <div class="container-fluid">
        <h2 class="brand-title p-4 ms-4">
            <?php echo htmlspecialchars($category['category_name']); ?>
        </h2>
    </div>
</nav>

<div class="container mt-5">
    <div class="row mb-5">
        <?php if (!empty($products)): ?>
        <?php foreach ($products as $row): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 d-flex flex-column text-center">
                <img src="img/<?php echo !empty($row['main_image']) ? htmlspecialchars($row['main_image']) : 'default-watch.png'; ?>"
                    class="card-img-top product-img" alt="<?php echo htmlspecialchars($row['product_name']); ?>" />

                <div class="card-body">
                    <p class="card-text">
                        <?php echo htmlspecialchars($row['product_name']); ?> <br>
                        <b>$<?php echo number_format($row['price'], 2); ?></b>
                    </p>
                    <a href="product-detail.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-dark">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php else: ?>
        <div class="col-12 text-center py-5">
            <h4 class="text-muted">Hiện chưa có sản phẩm nào trong danh mục này.</h4>
            <a href="index.php" class="btn btn-dark mt-3">Quay lại trang chủ</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<hr>

<style>
/* Giữ nguyên các Style đẹp bạn đã viết cho Calvin-Klein */
.navbar-category-header {
    background-color: #EADBC8;
    border-bottom: 1px solid #ddd;
    letter-spacing: 3.5px;
    font-family: 'Playfair Display', serif;
    padding: 12px 0;
}

.brand-title {
    color: #4B2E2B;
    font-weight: 700;
    font-size: 28px;
    text-transform: uppercase;
}

.card {
    transition: 0.3s;
    border: none;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    border-radius: 8px;
    overflow: hidden;
}

.card:hover {
    transform: scale(1.03);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
}

.card-body {
    background-color: #EADBC8 !important;
    padding: 16px;
    text-align: center;
}

.product-img {
    height: 300px;
    width: 100%;
    object-fit: contain;
    padding: 15px;
    background-color: #fff;
}

.btn-outline-dark {
    border: 1px solid #4B2E2B;
    color: #4B2E2B;
    background: transparent;
    font-size: 0.85rem;
    letter-spacing: 1px;
    transition: 0.4s;
    text-transform: uppercase;
    font-weight: 600;
    padding: 8px 20px;
    margin-top: 10px;
}

.btn-outline-dark:hover {
    background-color: #4B2E2B;
    color: #EADBC8;
}
</style>

<?php include "footer.php"; ?>