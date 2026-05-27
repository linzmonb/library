<?php
session_start();
require_once '../db_config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit();
}

$user_id = $_SESSION['user_id'];
$real_name = $_POST['real_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';

try {
    $stmt = $conn->prepare("UPDATE users SET real_name = :real_name, email = :email, phone = :phone WHERE id = :id");
    $stmt->bindParam(':real_name', $real_name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();
    
    // 更新session中的真实姓名
    $_SESSION['real_name'] = $real_name;
    
    echo json_encode(['success' => true, 'message' => '修改成功']);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>