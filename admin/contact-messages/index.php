<?php
include '../config.php';

// Check if admin is logged in
// You can add your own authentication here

// Get all contact messages
$page = $_GET['page'] ?? 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

try {
    // Get total messages
    $count_stmt = $conn->query("SELECT COUNT(*) as total FROM contact_messages");
    $total_messages = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
    $total_pages = ceil($total_messages / $per_page);

    // Get messages for current page
    $stmt = $conn->prepare("
        SELECT * FROM contact_messages 
        ORDER BY created_at DESC 
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $messages = [];
    $error = 'Lỗi: ' . $e->getMessage();
}

// Handle mark as read
if ($_GET['action'] === 'read' && $_GET['id']) {
    try {
        $stmt = $conn->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
        $stmt->execute([$_GET['id']]);
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Handle delete
if ($_GET['action'] === 'delete' && $_GET['id']) {
    try {
        $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$_GET['id']]);
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Handle reply
if ($_POST['action'] === 'reply' && $_POST['id']) {
    try {
        $stmt = $conn->prepare("
            UPDATE contact_messages 
            SET status = 'replied', reply_message = ?, replied_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$_POST['reply_message'], $_POST['id']]);
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Tin Nhắn Liên Hệ - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .badge-new { background-color: #667eea; }
        .badge-read { background-color: #6c757d; }
        .badge-replied { background-color: #28a745; }
        .message-row { cursor: pointer; transition: 0.3s; }
        .message-row:hover { background-color: #f8f9fa; }
        .timestamp { color: #6c757d; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="container-fluid mt-4">
        <h1 class="mb-4">
            <i class="fas fa-envelope me-2"></i>Quản Lý Tin Nhắn Liên Hệ
        </h1>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Tổng Tin Nhắn</h5>
                        <h2><?php echo $total_messages ?? 0; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Tin Nhắn Mới</h5>
                        <h2><?php 
                            $new_count = $conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'")->fetch(PDO::FETCH_ASSOC)['count'];
                            echo $new_count; 
                        ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Đã Đọc</h5>
                        <h2><?php 
                            $read_count = $conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'read'")->fetch(PDO::FETCH_ASSOC)['count'];
                            echo $read_count; 
                        ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Đã Trả Lời</h5>
                        <h2><?php 
                            $replied_count = $conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'replied'")->fetch(PDO::FETCH_ASSOC)['count'];
                            echo $replied_count; 
                        ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages Table -->
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">#</th>
                            <th width="15%">Tên</th>
                            <th width="20%">Email</th>
                            <th width="15%">Tiêu Đề</th>
                            <th width="10%">Trạng Thái</th>
                            <th width="15%">Ngày Gửi</th>
                            <th width="20%">Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($messages)): ?>
                            <?php foreach ($messages as $msg): ?>
                                <tr class="message-row" data-id="<?php echo $msg['id']; ?>">
                                    <td><?php echo htmlspecialchars($msg['id']); ?></td>
                                    <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                    <td><a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>"><?php echo htmlspecialchars($msg['email']); ?></a></td>
                                    <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $msg['status']; ?>">
                                            <?php 
                                                $status_label = [
                                                    'new' => 'Mới',
                                                    'read' => 'Đã đọc',
                                                    'replied' => 'Đã trả lời'
                                                ];
                                                echo $status_label[$msg['status']] ?? $msg['status'];
                                            ?>
                                        </span>
                                    </td>
                                    <td class="timestamp"><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $msg['id']; ?>">
                                            <i class="fas fa-eye"></i> Xem
                                        </button>
                                        <a href="?action=delete&id=<?php echo $msg['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa tin nhắn này?')">
                                            <i class="fas fa-trash"></i> Xóa
                                        </a>
                                    </td>
                                </tr>

                                <!-- View/Reply Modal -->
                                <div class="modal fade" id="viewModal<?php echo $msg['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"><?php echo htmlspecialchars($msg['subject']); ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Từ:</strong> <?php echo htmlspecialchars($msg['name']); ?></p>
                                                <p><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>"><?php echo htmlspecialchars($msg['email']); ?></a></p>
                                                <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($msg['phone']); ?></p>
                                                <p><strong>Ngày gửi:</strong> <?php echo date('d/m/Y H:i:s', strtotime($msg['created_at'])); ?></p>
                                                <hr>
                                                <p><strong>Tin nhắn:</strong></p>
                                                <div class="bg-light p-3 rounded">
                                                    <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                                                </div>

                                                <?php if ($msg['reply_message']): ?>
                                                    <hr>
                                                    <p><strong>Trả lời (<?php echo date('d/m/Y H:i', strtotime($msg['replied_at'])); ?>):</strong></p>
                                                    <div class="bg-success bg-opacity-10 p-3 rounded">
                                                        <?php echo nl2br(htmlspecialchars($msg['reply_message'])); ?>
                                                    </div>
                                                <?php else: ?>
                                                    <hr>
                                                    <form method="POST" class="mt-3">
                                                        <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                                        <input type="hidden" name="action" value="reply">
                                                        <div class="mb-3">
                                                            <label class="form-label"><strong>Trả lời:</strong></label>
                                                            <textarea class="form-control" name="reply_message" rows="4" placeholder="Nhập tin nhắn trả lời..." required></textarea>
                                                        </div>
                                                        <button type="submit" class="btn btn-success">
                                                            <i class="fas fa-check me-2"></i>Gửi trả lời
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                                <?php if ($msg['status'] === 'new'): ?>
                                                    <a href="?action=read&id=<?php echo $msg['id']; ?>" class="btn btn-primary">Đánh dấu đã đọc</a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Không có tin nhắn nào</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <nav aria-label="Page navigation" class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i === (int)$page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Redirect to message view when row is clicked
        document.querySelectorAll('.message-row').forEach(row => {
            row.addEventListener('click', (e) => {
                if (!e.target.closest('.btn, a')) {
                    const id = row.getAttribute('data-id');
                    const modal = new bootstrap.Modal(document.getElementById('viewModal' + id));
                    modal.show();
                }
            });
        });
    </script>
</body>
</html>
