<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo json_encode(['success' => false, 'message' => '权限不足']);
    exit();
}

require_once '../db_config.php';

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

try {
    if (!empty($keyword)) {
        $stmt = $conn->prepare("SELECT b.*, books.title AS book_title, users.username FROM borrows b JOIN books ON b.book_id = books.id JOIN users ON b.user_id = users.id WHERE books.title LIKE :keyword OR users.username LIKE :keyword ORDER BY b.borrow_date DESC");
        $keyword = '%' . $keyword . '%';
        $stmt->bindParam(':keyword', $keyword);
    } else {
        $stmt = $conn->prepare("SELECT b.*, books.title AS book_title, users.username FROM borrows b JOIN books ON b.book_id = books.id JOIN users ON b.user_id = users.id ORDER BY b.borrow_date DESC");
    }
    
    $stmt->execute();
    $borrows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'borrows' => $borrows]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => '查询失败: ' . $e->getMessage()]);
}
?>