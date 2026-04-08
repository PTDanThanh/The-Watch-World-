<?php
include "header.php";

// Get product ID from URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Invalid product ID</div></div>";
    include "footer.php";
    exit;
}

// Fetch product details
try {
    $stmt = $conn->prepare("
        SELECT p.*, c.category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.id = ?
    ");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        echo "<div class='container mt-5'><div class='alert alert-danger'>Product not found</div></div>";
        include "footer.php";
        exit;
    }
    
    // Fetch product images
    $stmt_images = $conn->prepare("SELECT filename FROM product_images WHERE product_id = ?");
    $stmt_images->execute([$product_id]);
    $images = $stmt_images->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Database error: " . htmlspecialchars($e->getMessage()) . "</div></div>";
    include "footer.php";
    exit;
}
?>

<div style="margin-top: 100px;"></div>

<div class="container mt-5 mb-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="product-info-rolex.php">Products</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['product_name']); ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Product Image Section -->
        <div class="col-md-6">
            <div class="product-image-container">
                <?php if (!empty($images)): ?>
                <?php
                        $firstImage = htmlspecialchars($images[0]['filename']);
                        $mainPath = file_exists(__DIR__ . '/uploads/products/' . $firstImage) ? 'uploads/products/' . $firstImage : 'img/' . $firstImage;
                        if (!file_exists(__DIR__ . '/uploads/products/' . $firstImage) && !file_exists(__DIR__ . '/img/' . $firstImage) && pathinfo($firstImage, PATHINFO_DIRNAME) !== '.') {
                            $mainPath = $firstImage; // nếu filename đã có đường dẫn đầy đủ
                        }
                    ?>
                <div
                    style="width: 100%; aspect-ratio: 1; display: flex; align-items: center; justify-content: center; background: #f8f9fa; padding: 30px; border-radius: 8px;">
                    <img id="mainImage" src="<?php echo $mainPath; ?>"
                        alt="<?php echo htmlspecialchars($product['product_name']); ?>" class="img-fluid"
                        style="max-width: 100%; max-height: 100%; object-fit: contain;">
                </div>

                <?php if (count($images) > 1): ?>
                <div class="mt-3 d-flex gap-2" style="overflow-x: auto;">
                    <?php foreach (array_slice($images, 0, 3) as $index => $image): ?>
                    <?php
                                    $thumbName = htmlspecialchars($image['filename']);
                                    $thumbPath = file_exists(__DIR__ . '/uploads/products/' . $thumbName) ? 'uploads/products/' . $thumbName : 'img/' . $thumbName;
                                    if (!file_exists(__DIR__ . '/uploads/products/' . $thumbName) && !file_exists(__DIR__ . '/img/' . $thumbName) && pathinfo($thumbName, PATHINFO_DIRNAME) !== '.') {
                                        $thumbPath = $thumbName;
                                    }
                                ?>
                    <img src="<?php echo $thumbPath; ?>" alt="thumbnail" class="img-thumbnail"
                        style="width: 80px; height: 80px; object-fit: contain; cursor: pointer; flex-shrink: 0;"
                        onclick="changeImage('<?php echo $thumbPath; ?>')">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <?php else: ?>
                <div
                    style="height: 500px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                    <p class="text-muted">No image available</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Details Section -->
        <div class="col-md-6">
            <h1 class="mb-3" style="font-family: 'Playfair Display', serif; color: #4B2E2B; font-size: 2.5rem;">
                <?php echo htmlspecialchars($product['product_name']); ?>
            </h1>

            <?php if ($product['category_name']): ?>
            <p class="text-muted mb-2">
                <span class="badge bg-secondary"><?php echo htmlspecialchars($product['category_name']); ?></span>
            </p>
            <?php endif; ?>

            <div class="mb-4">
                <h2 class="text-danger" style="font-size: 2rem; font-weight: bold;">
                    $<?php echo number_format($product['price'], 2); ?>
                </h2>
            </div>

            <!-- Product Details Grid -->
            <div class="row g-3 mb-4">
                <?php if ($product['case_size']): ?>
                <div class="col-md-6">
                    <label class="fw-bold text-muted">Case Size:</label>
                    <p><?php echo htmlspecialchars($product['case_size']); ?></p>
                </div>
                <?php endif; ?>

                <?php if ($product['case_material']): ?>
                <div class="col-md-6">
                    <label class="fw-bold text-muted">Case Material:</label>
                    <p><?php echo htmlspecialchars($product['case_material']); ?></p>
                </div>
                <?php endif; ?>

                <?php if ($product['movement']): ?>
                <div class="col-md-6">
                    <label class="fw-bold text-muted">Movement:</label>
                    <p><?php echo htmlspecialchars($product['movement']); ?></p>
                </div>
                <?php endif; ?>

                <div class="col-md-6">
                    <label class="fw-bold text-muted">Stock:</label>
                    <p>
                        <?php 
                            if ($product['stock'] > 0) {
                                echo "<span class='badge bg-success'>In Stock (" . $product['stock'] . ")</span>";
                            } else {
                                echo "<span class='badge bg-danger'>Out of Stock</span>";
                            }
                        ?>
                    </p>
                </div>
            </div>

            <!-- Short Description -->
            <?php if ($product['short_description']): ?>
            <div class="mb-4">
                <h5 class="fw-bold">Short Description</h5>
                <p><?php echo nl2br(htmlspecialchars($product['short_description'])); ?></p>
            </div>
            <?php endif; ?>

            <!-- Add to Cart Section -->
            <div class="mb-4">
                <label for="quantity" class="form-label fw-bold">Quantity:</label>
                <div class="input-group" style="width: 150px;">
                    <button class="btn btn-outline-dark" type="button" onclick="decreaseQty()">−</button>
                    <input type="number" id="quantity" class="form-control text-center" value="1" min="1"
                        max="<?php echo $product['stock']; ?>">
                    <button class="btn btn-outline-dark" type="button" onclick="increaseQty()">+</button>
                </div>
            </div>

            <div class="d-grid gap-2">
                <?php 
    // 1. Kiểm tra xem có phải Admin không
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): 
    ?>
                <div class="alert alert-info py-2 small mb-0 border-0 shadow-sm">
                    <i class="fas fa-info-circle me-2"></i> Administrator mode: Purchasing is disabled.
                </div>
                <a href="admin/products/edit.php?id=<?= $product['id'] ?>"
                    class="btn btn-dark btn-lg w-100 p-3 shadow-sm">
                    <i class="fas fa-edit me-1"></i> Edit Product
                </a>

                <?php 
    // 2. Nếu không phải Admin, kiểm tra hàng tồn kho
    elseif ($product['stock'] > 0): 
    ?>
                <button type="button" onclick="addToCart(<?= $product['id'] ?>)"
                    class="btn btn-dark btn-lg w-100 p-3 shadow-sm">
                    <i class="fas fa-shopping-bag me-2"></i> ADD TO CART
                </button>

                <?php 
    // 3. Trường hợp hết hàng
    else: 
    ?>
                <button class="btn btn-secondary btn-lg w-100 p-3" disabled>
                    <i class="fas fa-exclamation-triangle me-2"></i> OUT OF STOCK
                </button>
                <?php endif; ?>
            </div>

            <!-- Share Section -->
            <div class="mt-4">
                <a href="#" class="btn btn-outline-secondary btn-sm me-2"><i class="fab fa-facebook"></i> Share</a>
                <a href="#" class="btn btn-outline-secondary btn-sm me-2"><i class="fab fa-twitter"></i> Tweet</a>
                <a href="#" class="btn btn-outline-secondary btn-sm"><i class="fas fa-heart"></i> Wishlist</a>
            </div>
        </div>
    </div>

    <!-- Full Description -->
    <?php if ($product['description']): ?>
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4" style="color: #4B2E2B; border-bottom: 2px solid #EADBC8; padding-bottom: 10px;">
                Description
            </h3>
            <div style="line-height: 1.8; color: #666;">
                <?php echo nl2br(htmlspecialchars($product['description'])); ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<hr>

<style>
.product-image-container {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
}

.img-thumbnail {
    border: 2px solid transparent;
    transition: 0.3s;
}

.img-thumbnail:hover {
    border-color: #4B2E2B;
    cursor: pointer;
}

.breadcrumb {
    background: transparent;
    padding: 0;
}

.breadcrumb-item a {
    color: #4B2E2B;
    text-decoration: none;
}

.breadcrumb-item a:hover {
    text-decoration: underline;
}

.input-group .btn {
    border-color: #4B2E2B;
    color: #4B2E2B;
}

.input-group .btn:hover {
    background-color: #4B2E2B;
    color: white;
}

.btn-dark {
    background-color: #4B2E2B;
    border-color: #4B2E2B;
}

.btn-dark:hover {
    background-color: #351f1d;
    border-color: #351f1d;
}
</style>

<script>
function changeImage(src) {
    document.getElementById('mainImage').src = src;
}

function increaseQty() {
    const qty = document.getElementById('quantity');
    const max = parseInt(qty.getAttribute('max'));
    if (parseInt(qty.value) < max) {
        qty.value = parseInt(qty.value) + 1;
    }
}

function decreaseQty() {
    const qty = document.getElementById('quantity');
    if (parseInt(qty.value) > 1) {
        qty.value = parseInt(qty.value) - 1;
    }
}

function addToCart(productId) {
    const quantity = document.getElementById('quantity').value;

    // Create FormData for AJAX request
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    formData.append('action', 'add');

    fetch('api/cart.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update cart badge
                updateCartBadge(data.cart_count);
                // Show success message
                showSuccessMessage(data.message);
                // Reset quantity
                document.getElementById('quantity').value = 1;
            } else {
                alert('Error: ' + (data.message || 'Unable to add to cart'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error adding to cart');
        });
}

function updateCartBadge(count) {
    const badge = document.querySelector('.cart-badge');
    if (badge) {
        badge.textContent = count;
    }
}

function showSuccessMessage(message) {
    // Create temporary success message
    const successDiv = document.createElement('div');
    successDiv.className = 'alert alert-success position-fixed';
    successDiv.style.cssText = 'top: 130px; right: 20px; z-index: 9999; max-width: 300px;';
    successDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i>' + message;
    document.body.appendChild(successDiv);

    // Remove after 3 seconds
    setTimeout(() => {
        successDiv.remove();
    }, 3000);
}

// Load initial cart count on page load
document.addEventListener('DOMContentLoaded', function() {
    fetch('api/cart.php?action=get')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCartBadge(data.cart_count);
            }
        })
        .catch(error => console.error('Error loading cart:', error));
});
</script>

<?php
include "footer.php";
?>