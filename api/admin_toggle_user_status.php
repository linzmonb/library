<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => '未授权访问']);
    exit;
}

require_once 'config.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = isset($data['id']) ? (int)$data['id'] : 0;

try {
    $pdo = getDBConnection();
    
    $stmt = $pdo->prepare("SELECT status FROM readers WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo json_encode(['success' => false, 'message' => '用户不存在']);
        exit;
    }
    
    $newStatus = $user['status'] == 1 ? 0 : 1;
    $message = $newStatus == 1 ? '账号已启用' : '账号已禁用';
    
    $stmt = $pdo->prepare("UPDATE readers SET status = ? WHERE id = ?");
    $stmt->execute([$newStatus, $id]);
    
    echo json_encode(['success' => true, 'message' => $message]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => '数据库错误: ' . $e->getMessage()]);
}
?>
