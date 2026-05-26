<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo json_encode(['success' => false, 'message' => '权限不足']);
    exit();
}

require_once '../db_config.php';

$id = isset($_POST['id']) ? $_POST['id'] : '';

if (empty($id)) {
    echo json_encode(['success' => false, 'message' => '请选择借阅记录']);
    exit();
}

try {
    $conn->beginTransaction();
    
    $stmt = $conn->prepare("SELECT * FROM borrows WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $borrow = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$borrow || $borrow['status'] !== 'borrowed') {
        echo json_encode(['success' => false, 'message' => '借阅记录不存在或已归还']);
        exit();
    }
    
    $stmt = $conn->prepare("UPDATE borrows SET status = 'returned', return_date = NOW() WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    $stmt = $conn->prepare("UPDATE books SET status = 'available' WHERE id = :book_id");
    $stmt->bindParam(':book_id', $borrow['book_id']);
    $stmt->execute();
    
    $conn->commit();
    
    echo json_encode(['success' => true, 'message' => '归还成功']);
} catch(PDOException $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => '归还失败: ' . $e->getMessage()]);
}
?>