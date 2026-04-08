<?php
header('Content-Type: application/json');
session_start();

require_once '../config.php';

$response = ['success' => false, 'message' => ''];

try {
    $method = $_SERVER['REQUEST_METHOD'];
    $action = null;

    if ($method == 'POST') {
        $action = $_POST['action'] ?? null;
    } elseif ($method == 'GET') {
        // Allow direct browser access to show cart
        $action = $_GET['action'] ?? 'get';
    }

    if ($action) {
        if ($action == 'add') {
            $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

            if ($product_id <= 0 || $quantity <= 0) {
                $response['message'] = 'Invalid product or quantity';
                echo json_encode($response);
                exit;
            }

            // Verify product exists and get image
            $stmt = $conn->prepare("
                SELECT p.id, p.product_name, p.price, p.stock, pi.filename as image
                FROM products p
                LEFT JOIN product_images pi ON p.id = pi.product_id
                WHERE p.id = ?
                ORDER BY pi.id ASC
                LIMIT 1
            ");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                $response['message'] = 'Product not found';
                echo json_encode($response);
                exit;
            }

            if ($product['stock'] < $quantity) {
                $response['message'] = 'Insufficient stock available';
                echo json_encode($response);
                exit;
            }

            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$product_id] = [
                    'product_id' => $product_id,
                    'product_name' => $product['product_name'],
                    'price' => $product['price'],
                    'image' => $product['image'] ?? '',
                    'quantity' => $quantity
                ];
            }

            $response['success'] = true;
            $response['message'] = $product['product_name'] . ' added to cart successfully!';
            $response['cart_count'] = count($_SESSION['cart']);

        } elseif ($action == 'update') {
            $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

            if ($product_id <= 0 || $quantity <= 0) {
                $response['message'] = 'Invalid product or quantity';
            } elseif (!isset($_SESSION['cart'][$product_id])) {
                $response['message'] = 'Product not in cart';
            } else {
                $_SESSION['cart'][$product_id]['quantity'] = $quantity;
                $response['success'] = true;
                $response['message'] = 'Quantity updated';
                $response['cart_count'] = count($_SESSION['cart']);
            }

        } elseif ($action == 'remove') {
            $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

            if ($product_id > 0 && isset($_SESSION['cart'][$product_id])) {
                unset($_SESSION['cart'][$product_id]);
                $response['success'] = true;
                $response['message'] = 'Product removed from cart';
                $response['cart_count'] = count($_SESSION['cart']);
            } else {
                $response['message'] = 'Product not found in cart';
            }

        } elseif ($action == 'get') {
            $response['success'] = true;
            $response['cart'] = $_SESSION['cart'] ?? [];
            $response['cart_count'] = count($_SESSION['cart'] ?? []);

            // Calculate totals
            $subtotal = 0;
            foreach ($response['cart'] as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }
            $response['subtotal'] = $subtotal;
            $response['tax'] = $subtotal * 0.1; // 10% tax
            $response['total'] = $response['subtotal'] + $response['tax'];

            if (empty($response['cart'])) {
                $response['message'] = 'Cart is empty';
            } else {
                $response['message'] = 'Cart fetched successfully';
            }

        } else {
            $response['message'] = 'Invalid action';
        }
    } else {
        $response['message'] = 'No action specified';
    }
} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
}

echo json_encode($response);
?>