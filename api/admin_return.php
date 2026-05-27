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
    
    $stmt = $pdo->prepare("SELECT * FROM borrow_records WHERE id = ?");
    $stmt->execute([$id]);
    $borrow = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$borrow) {
        echo json_encode(['success' => false, 'message' => '借阅记录不存在']);
        exit;
    }
    
    if ($borrow['status'] == 2) {
        echo json_encode(['success' => false, 'message' => '该图书已归还']);
        exit;
    }
    
    $pdo->beginTransaction();
    
    $stmt = $pdo->prepare("
        UPDATE borrow_records 
        SET status = 2, return_date = NOW() 
        WHERE id = ?
    ");
    $stmt->execute([$id]);
    
    $stmt = $pdo->prepare("UPDATE books SET available = available + 1 WHERE id = ?");
    $stmt->execute([$borrow['book_id']]);
    
    $pdo->commit();
    
    echo json_encode(['success' => true, 'message' => '归还成功']);
    
} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => '数据库错误: ' . $e->getMessage()]);
}
?>
