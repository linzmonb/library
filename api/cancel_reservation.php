<?php
session_start();
require_once '../db_config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit();
}

if (!isset($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => '缺少预约ID']);
    exit();
}

$user_id = $_SESSION['user_id'];
$reservation_id = $_POST['id'];

try {
    $conn->beginTransaction();
    
    // 检查预约是否属于当前用户
    $stmt = $conn->prepare("SELECT book_id FROM reservations WHERE id = :id AND user_id = :user_id AND status = 'pending'");
    $stmt->bindParam(':id', $reservation_id);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        echo json_encode(['success' => false, 'message' => '预约不存在或已处理']);
        exit();
    }
    
    $book_id = $stmt->fetch(PDO::FETCH_ASSOC)['book_id'];
    
    // 更新预约状态为取消
    $stmt = $conn->prepare("UPDATE reservations SET status = 'cancelled' WHERE id = :id");
    $stmt->bindParam(':id', $reservation_id);
    $stmt->execute();
    
    // 更新其他预约的排队位置
    $stmt = $conn->prepare("UPDATE reservations SET queue_position = queue_position - 1 WHERE book_id = :book_id AND status = 'pending' AND queue_position > (SELECT queue_position FROM reservations WHERE id = :id)");
    $stmt->bindParam(':book_id', $book_id);
    $stmt->bindParam(':id', $reservation_id);
    $stmt->execute();
    
    $conn->commit();
    
    echo json_encode(['success' => true, 'message' => '取消预约成功']);
} catch(PDOException $e) {
    $conn->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>