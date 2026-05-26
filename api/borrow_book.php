<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '未登录']);
    exit();
}

require_once '../db_config.php';

$book_id = isset($_POST['book_id']) ? $_POST['book_id'] : '';

if (empty($book_id)) {
    echo json_encode(['success' => false, 'message' => '请选择图书']);
    exit();
}

try {
    $conn->beginTransaction();
    
    // 检查用户当前借阅数量
    $stmt = $conn->prepare("SELECT COUNT(*) as current_borrows FROM borrows WHERE user_id = :user_id AND status = 'borrowed'");
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $current_borrows = $result['current_borrows'];
    
    // 获取用户最大借阅数量
    $max_borrow = $_SESSION['max_borrow'] ?? 5;
    
    // 检查是否达到借阅上限
    if ($current_borrows >= $max_borrow) {
        echo json_encode(['success' => false, 'message' => "已达到最大借阅数量（{$max_borrow}本），请先归还部分图书"]);
        exit();
    }
    
    // 检查图书状态
    $stmt = $conn->prepare("SELECT status FROM books WHERE id = :book_id");
    $stmt->bindParam(':book_id', $book_id);
    $stmt->execute();
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$book || $book['status'] !== 'available') {
        echo json_encode(['success' => false, 'message' => '该图书不可借阅']);
        exit();
    }
    
    $due_date = date('Y-m-d', strtotime('+30 days'));
    
    // 创建借阅记录
    $stmt = $conn->prepare("INSERT INTO borrows (user_id, book_id, borrow_date, due_date, status) VALUES (:user_id, :book_id, NOW(), :due_date, 'borrowed')");
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->bindParam(':book_id', $book_id);
    $stmt->bindParam(':due_date', $due_date);
    $stmt->execute();
    
    // 更新图书状态
    $stmt = $conn->prepare("UPDATE books SET status = 'borrowed', borrow_count = borrow_count + 1 WHERE id = :book_id");
    $stmt->bindParam(':book_id', $book_id);
    $stmt->execute();
    
    $conn->commit();
    
    echo json_encode(['success' => true, 'message' => '借阅成功']);
} catch(PDOException $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => '借阅失败: ' . $e->getMessage()]);
}
?>