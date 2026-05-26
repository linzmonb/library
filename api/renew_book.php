<?php
session_start();
require_once '../db_config.php';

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
    $stmt = $conn->prepare("SELECT renew_count, due_date FROM borrows WHERE id = :id AND user_id = :user_id AND status = 'borrowed'");
    $stmt->bindParam(':id', $borrow_id);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        echo json_encode(['success' => false, 'message' => '借阅记录不存在或已归还']);
        exit();
    }
    
    $borrow = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // 检查续借次数
    if ($borrow['renew_count'] >= 2) {
        echo json_encode(['success' => false, 'message' => '已达到续借上限（最多续借2次）']);
        exit();
    }
    
    // 更新续借信息：续借次数+1，到期日期延长30天
    $new_due_date = date('Y-m-d', strtotime($borrow['due_date'] . ' +30 days'));
    $new_renew_count = $borrow['renew_count'] + 1;
    
    $stmt = $conn->prepare("UPDATE borrows SET due_date = :due_date, renew_count = :renew_count WHERE id = :id");
    $stmt->bindParam(':due_date', $new_due_date);
    $stmt->bindParam(':renew_count', $new_renew_count);
    $stmt->bindParam(':id', $borrow_id);
    $stmt->execute();
    
    $conn->commit();
    
    echo json_encode(['success' => true, 'message' => '续借成功，新的到期日期：' . $new_due_date]);
} catch(PDOException $e) {
    $conn->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>