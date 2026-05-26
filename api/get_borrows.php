<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '未登录']);
    exit();
}

require_once '../db_config.php';

try {
    // 查询用户的所有借阅记录，包括已归还和借阅中的
    $stmt = $conn->prepare("SELECT br.*, books.title AS book_title, books.location FROM borrow_records br JOIN books ON br.book_id = books.id WHERE br.reader_id = :reader_id ORDER BY br.borrow_date DESC");
    $stmt->bindParam(':reader_id', $_SESSION['user_id']);
    $stmt->execute();
    $borrows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 统计借阅中的数量（status=1）
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM borrow_records WHERE reader_id = :reader_id AND status = 1");
    $stmt->bindParam(':reader_id', $_SESSION['user_id']);
    $stmt->execute();
    $active_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    echo json_encode([
        'success' => true, 
        'borrows' => $borrows,
        'active_count' => $active_count
    ]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => '查询失败: ' . $e->getMessage()]);
}
?>