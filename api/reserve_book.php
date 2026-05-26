<?php
session_start();
require_once '../db_config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit();
}

if (!isset($_POST['book_id'])) {
    echo json_encode(['success' => false, 'message' => '缺少图书ID']);
    exit();
}

$user_id = $_SESSION['user_id'];
$book_id = $_POST['book_id'];

try {
    $conn->beginTransaction();
    
    // 检查是否已经预约过
    $stmt = $conn->prepare("SELECT id FROM reservations WHERE user_id = :user_id AND book_id = :book_id AND status IN ('pending', 'approved')");
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':book_id', $book_id);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => '您已经预约过这本书']);
        exit();
    }
    
    // 获取当前排队位置
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM reservations WHERE book_id = :book_id AND status = 'pending'");
    $stmt->bindParam(':book_id', $book_id);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $queue_position = $result['count'] + 1;
    
    // 创建预约记录
    $stmt = $conn->prepare("INSERT INTO reservations (user_id, book_id, queue_position) VALUES (:user_id, :book_id, :queue_position)");
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':book_id', $book_id);
    $stmt->bindParam(':queue_position', $queue_position);
    $stmt->execute();
    
    $conn->commit();
    
    echo json_encode(['success' => true, 'message' => '预约成功，当前排队第 ' . $queue_position . ' 位']);
} catch(PDOException $e) {
    $conn->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>