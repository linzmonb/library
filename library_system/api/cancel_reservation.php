<?php
session_start();
require_once '../db_config.php';

header('Content-Type: application/json; charset=UTF-8');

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
    $stmt = $conn->prepare("SELECT book_id FROM reservation_records WHERE id = :id AND reader_id = :reader_id AND status = 1");
    $stmt->bindParam(':id', $reservation_id);
    $stmt->bindParam(':reader_id', $user_id);
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        echo json_encode(['success' => false, 'message' => '预约不存在或已处理']);
        exit();
    }
    
    // 更新预约状态为取消（状态4=已取消）
    $stmt = $conn->prepare("UPDATE reservation_records SET status = 4 WHERE id = :id");
    $stmt->bindParam(':id', $reservation_id);
    $stmt->execute();
    
    $conn->commit();
    
    echo json_encode(['success' => true, 'message' => '取消预约成功']);
} catch(PDOException $e) {
    $conn->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>