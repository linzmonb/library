<?php
session_start();
require_once '../db_config.php';

header('Content-Type: application/json; charset=UTF-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit();
}

if (!isset($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => '缺少借阅ID']);
    exit();
}

$user_id = $_SESSION['user_id'];
$borrow_id = $_POST['id'];

try {
    $conn->beginTransaction();
    
    // 检查借阅记录
    $stmt = $conn->prepare("SELECT due_date, renew_count FROM borrow_records WHERE id = :id AND reader_id = :reader_id AND status = 1");
    $stmt->bindParam(':id', $borrow_id);
    $stmt->bindParam(':reader_id', $user_id);
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        echo json_encode(['success' => false, 'message' => '借阅记录不存在或已归还']);
        exit();
    }
    
    $borrow = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // 检查续借次数
    if ($borrow['renew_count'] >= 2) {
        echo json_encode(['success' => false, 'message' => '续借次数已达上限（2次）']);
        exit();
    }
    
    // 更新到期日期延长30天，并增加续借次数
    $new_due_date = date('Y-m-d H:i:s', strtotime($borrow['due_date'] . ' +30 days'));
    
    $stmt = $conn->prepare("UPDATE borrow_records SET due_date = :due_date, renew_count = renew_count + 1 WHERE id = :id");
    $stmt->bindParam(':due_date', $new_due_date);
    $stmt->bindParam(':id', $borrow_id);
    $stmt->execute();
    
    $conn->commit();
    
    echo json_encode(['success' => true, 'message' => '续借成功，新的到期日期：' . date('Y-m-d', strtotime($new_due_date))]);
} catch(PDOException $e) {
    $conn->rollBack();
    error_log('续借失败: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => '续借失败，请稍后重试']);
}
?>