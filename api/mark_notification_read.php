<?php
session_start();
require_once '../db_config.php';

header('Content-Type: application/json; charset=UTF-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit();
}

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => '缺少通知ID']);
    exit();
}

$user_id = $_SESSION['user_id'];
$notification_id = $_GET['id'];

try {
    $stmt = $conn->prepare("UPDATE notifications SET is_read = TRUE WHERE id = :id AND reader_id = :reader_id");
    $stmt->bindParam(':id', $notification_id);
    $stmt->bindParam(':reader_id', $user_id);
    $stmt->execute();
    
    echo json_encode(['success' => true, 'message' => '标记已读成功']);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>