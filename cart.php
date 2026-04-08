<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "header.php";


$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

// Fetch images from database for items without image in session (fallback)
if (!empty($cart)) {
    foreach ($cart as $id => $item) {
        if (empty($item['image'])) {
            try {
                $stmt = $conn->prepare("
                    SELECT filename FROM product_images 
                    WHERE product_id = ? 
                    ORDER BY id ASC
                    LIMIT 1
                ");
                $stmt->execute([$id]);
                $imageResult = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($imageResult) {
                    $cart[$id]['image'] = $imageResult['filename'];
                }
            } catch (Exception $e) {
                // Fallback to default if query fails
                $cart[$id]['image'] = '';
            }
        }
    }
}

$subtotal = 0;
foreach ($cart as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$tax = $subtotal * 0.1;
$total = $subtotal + $tax;
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8">
            <h4 class="mb-4 fw-bold">CART</h4>
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($cart)): ?>
                    <?php foreach($cart as $id => $item): ?>
                    <tr>
                        <td>
                            <?php 
                                $imgName = !empty($item['image']) ? $item['image'] : null;
                                $imgPath = null;
                                
                                // Try to find image in different locations
                                if ($imgName) {
                                    $possiblePaths = [
                                        'uploads/products/' . $imgName,
                                        'img/' . $imgName
                                    ];
                                    
                                    foreach ($possiblePaths as $path) {
                                        if (file_exists($path)) {
                                            $imgPath = $path;
                                            break;
                                        }
                                    }
                                }
                                
                                // Use default if not found
                                if (!$imgPath) {
                                    $imgPath = 'img/default-product.jpg';
                                }
                            ?>
                            <img src="<?php echo htmlspecialchars($imgPath); ?>" class="img-thumbnail"
                                style="width: 80px; height: 80px; object-fit: cover;"
                                onerror="this.src='img/default-product.jpg';" alt="Product Image">
                        </td>

                        <td>
                            <strong><?php echo htmlspecialchars($item['product_name']); ?></strong><br>
                            <small class="text-muted">ID: #<?php echo (int)$id; ?></small>
                        </td>
                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <div class="input-group input-group-sm" style="width: 120px;">
                                <button class="btn btn-outline-secondary btn-sm" type="button"
                                    onclick="updateQuantity(<?php echo $id; ?>, -1)">−</button>
                                <input type="number" class="form-control text-center quantity-input"
                                    value="<?php echo $item['quantity']; ?>" min="1"
                                    data-product-id="<?php echo $id; ?>" readonly>
                                <button class="btn btn-outline-secondary btn-sm" type="button"
                                    onclick="updateQuantity(<?php echo $id; ?>, 1)">+</button>
                            </div>
                        </td>
                        <td class="fw-bold">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        <td><a href="api/remove-cart.php?id=<?php echo $id; ?>"
                                class="btn btn-sm btn-outline-danger">Delete</a></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">Cart is empty.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="col-md-4">
            <div class="card p-5 shadow-sm border-0 bg-light cart-summary">
                <h5 class="fw-bold">Order Summary</h5>
                <hr>
                <div class="d-flex justify-content-between">
                    <span>Subtotal:</span>
                    <span>$<?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    <span>Tax (10%):</span>
                    <span>$<?php echo number_format($tax, 2); ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold">Total:</span>
                    <span class="fw-bold text-danger fs-4">$<?php echo number_format($total, 2); ?></span>
                </div>
                <button class="btn btn-dark w-100 py-2 fw-bold">PROCEED TO CHECKOUT</button>
                <a href="index.php" class="btn btn-link w-100 mt-2 text-dark text-decoration-none">← Continue
                    Shopping</a>
            </div>
        </div>
    </div>
</div>

<script>
function updateQuantity(productId, change) {
    const input = document.querySelector(`input[data-product-id="${productId}"]`);
    if (!input) return;

    let currentQty = parseInt(input.value);
    let newQty = currentQty + change;

    if (newQty < 1) return; // Minimum 1

    // Update UI immediately
    input.value = newQty;

    // Update cart via AJAX
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', newQty);
    formData.append('action', 'update'); // Use update action to set quantity

    fetch('api/cart.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload page to update totals
                location.reload();
            } else {
                // Revert on error
                input.value = currentQty;
                alert('Error updating quantity: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            input.value = currentQty;
            alert('Error updating quantity');
        });
}

// Load initial cart count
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

function updateCartTotals(cartData) {
    // Update cart badge
    updateCartBadge(cartData.cart_count);

    // Update totals
    const subtotalEl = document.querySelector('.cart-summary .d-flex.justify-content-between span:last-child');
    const taxEl = document.querySelector('.cart-summary .d-flex.justify-content-between:nth-child(3) span:last-child');
    const totalEl = document.querySelector(
        '.cart-summary .d-flex.justify-content-between:nth-child(5) span:last-child');

    if (subtotalEl) subtotalEl.textContent = '$' + cartData.subtotal.toFixed(2);
    if (taxEl) taxEl.textContent = '$' + cartData.tax.toFixed(2);
    if (totalEl) totalEl.textContent = '$' + cartData.total.toFixed(2);

    // Update individual item totals
    Object.keys(cartData.cart).forEach(productId => {
        const item = cartData.cart[productId];
        const row = document.querySelector(`input[data-product-id="${productId}"]`).closest('tr');
        const totalCell = row.querySelector('td:nth-child(5)');
        if (totalCell) {
            totalCell.textContent = '$' + (item.price * item.quantity).toFixed(2);
        }
    });
}
</script>
<?php include 'footer.php'; ?>