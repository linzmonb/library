<?php
session_start();
require_once '../db_config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit();
}

$user_id = $_SESSION['user_id'];
$real_name = trim($_POST['real_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');

// 表单校验
if (empty($real_name)) {
    echo json_encode(['success' => false, 'message' => '真实姓名不能为空']);
    exit();
}

// 邮箱格式校验
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => '邮箱格式不正确']);
    exit();
}

// 电话格式校验（中国大陆手机号）
if (!empty($phone) && !preg_match('/^1[3-9]\d{9}$/', $phone)) {
    echo json_encode(['success' => false, 'message' => '手机号码格式不正确']);
    exit();
}

try {
    $stmt = $conn->prepare("UPDATE readers SET real_name = :real_name, email = :email, phone = :phone WHERE id = :id");
    $stmt->bindParam(':real_name', $real_name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();
    
    // 更新session中的真实姓名
    $_SESSION['real_name'] = $real_name;
    
    echo json_encode(['success' => true, 'message' => '资料修改成功！']);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => '数据库操作失败：' . $e->getMessage()]);
}
?>