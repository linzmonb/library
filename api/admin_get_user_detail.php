<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => '未授权访问']);
    exit;
}

require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    $pdo = getDBConnection();
    
    $stmt = $pdo->prepare("
        SELECT r.*,
               (SELECT COUNT(*) FROM borrow_records WHERE reader_id = r.id AND status IN (1, 3)) as currentBorrowCount,
               DATE_FORMAT(r.created_at, '%Y-%m-%d %H:%i') as createdAt
        FROM readers r
        WHERE r.id = ?
    ");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo json_encode(['success' => false, 'message' => '用户不存在']);
        exit;
    }
    
    $stmt = $pdo->prepare("
        SELECT br.*, b.title as bookTitle,
               DATE_FORMAT(br.borrow_date, '%Y-%m-%d') as borrowDate,
               DATE_FORMAT(br.due_date, '%Y-%m-%d') as dueDate,
               DATE_FORMAT(br.return_date, '%Y-%m-%d') as returnDate
        FROM borrow_records br
        JOIN books b ON br.book_id = b.id
        WHERE br.reader_id = ?
        ORDER BY br.borrow_date DESC
        LIMIT 20
    ");
    $stmt->execute([$id]);
    $borrows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'user' => $user,
        'borrows' => $borrows
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => '数据库错误: ' . $e->getMessage()]);
}
?>
