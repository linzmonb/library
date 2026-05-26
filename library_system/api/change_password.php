<?php
session_start();
require_once '../db_config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit();
}

$user_id = $_SESSION['user_id'];
$old_password = $_POST['old_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';

try {
    // 验证原密码
    $stmt = $conn->prepare("SELECT id FROM users WHERE id = :id AND password = :password");
    $stmt->bindParam(':id', $user_id);
    $stmt->bindParam(':password', $old_password);
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        echo json_encode(['success' => false, 'message' => '原密码错误']);
        exit();
    }
    
    // 更新密码
    $stmt = $conn->prepare("UPDATE users SET password = :password WHERE id = :id");
    $stmt->bindParam(':password', $new_password);
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();
    
    echo json_encode(['success' => true, 'message' => '密码修改成功']);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>