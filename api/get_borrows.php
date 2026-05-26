<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '未登录']);
    exit();
}

require_once '../db_config.php';

try {
    $stmt = $conn->prepare("SELECT b.*, books.title AS book_title, books.location FROM borrows b JOIN books ON b.book_id = books.id WHERE b.user_id = :user_id ORDER BY b.borrow_date DESC");
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();
    $borrows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'borrows' => $borrows]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => '查询失败: ' . $e->getMessage()]);
}
?>