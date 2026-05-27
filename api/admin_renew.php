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
    
    if ($borrow['status'] != 1) {
        echo json_encode(['success' => false, 'message' => '只有借阅中的记录才能续借']);
        exit;
    }
    
    if ($borrow['renew_count'] >= 2) {
        echo json_encode(['success' => false, 'message' => '最多只能续借2次']);
        exit;
    }
    
    $newDueDate = date('Y-m-d', strtotime($borrow['due_date'] . ' +30 days'));
    
    $stmt = $pdo->prepare("
        UPDATE borrow_records 
        SET due_date = ?, renew_count = renew_count + 1 
        WHERE id = ?
    ");
    $stmt->execute([$newDueDate, $id]);
    
    echo json_encode(['success' => true, 'message' => '续借成功']);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => '数据库错误: ' . $e->getMessage()]);
}
?>
