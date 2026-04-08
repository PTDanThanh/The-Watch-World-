<?php
header('Content-Type: application/json');
session_start();

require_once '../config.php';

$response = ['success' => false, 'message' => ''];

try {
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        $response['message'] = 'Unauthorized: Please log in first';
        echo json_encode($response);
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $action = $_POST['action'] ?? null;

    if ($action === 'update_profile') {
        // Get and validate input
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validation
        if (empty($first_name) || empty($last_name)) {
            $response['message'] = 'First name and last name are required';
            echo json_encode($response);
            exit;
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response['message'] = 'Please enter a valid email address';
            echo json_encode($response);
            exit;
        }

        // Check if email is already used by another user
        $check_email_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check_email_stmt->execute([$email, $user_id]);
        if ($check_email_stmt->rowCount() > 0) {
            $response['message'] = 'This email is already in use by another account';
            echo json_encode($response);
            exit;
        }

        // Build update query
        $sql = "UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, address = ?";
        $params = [$first_name, $last_name, $email, $phone, $address];

        // Add password to update if provided
        if (!empty($password)) {
            // Validate password length
            if (strlen($password) < 6) {
                $response['message'] = 'Password must be at least 6 characters long';
                echo json_encode($response);
                exit;
            }
            $sql .= ", password = ?";
            $params[] = password_hash($password, PASSWORD_BCRYPT);
        }

        $sql .= " WHERE id = ?";
        $params[] = $user_id;

        // Execute update
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        if ($stmt->rowCount() > 0 || true) { // true because rowCount might be 0 if no changes
            // Update session data
            $_SESSION['user_email'] = $email;

            $response['success'] = true;
            $response['message'] = 'Profile updated successfully!';
        } else {
            $response['message'] = 'Failed to update profile';
        }

    } else {
        $response['message'] = 'Invalid action';
    }

} catch (PDOException $e) {
    $response['message'] = 'Database error: ' . $e->getMessage();
    http_response_code(500);
} catch (Exception $e) {
    $response['message'] = 'An error occurred: ' . $e->getMessage();
    http_response_code(500);
}

echo json_encode($response);
?>
