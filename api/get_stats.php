<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo json_encode(['success' => false, 'message' => '权限不足']);
    exit();
}

require_once '../db_config.php';

try {
    $stmt = $conn->query("SELECT COUNT(*) FROM books");
    $total_books = $stmt->fetchColumn();
    
    $stmt = $conn->query("SELECT COUNT(*) FROM books WHERE status = 'available'");
    $available_books = $stmt->fetchColumn();
    
    $stmt = $conn->query("SELECT COUNT(*) FROM books WHERE status = 'borrowed'");
    $borrowed_books = $stmt->fetchColumn();
    
    $stmt = $conn->query("SELECT COUNT(*) FROM borrows");
    $total_borrows = $stmt->fetchColumn();
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_books' => $total_books,
            'available_books' => $available_books,
            'borrowed_books' => $borrowed_books,
            'total_borrows' => $total_borrows
        ]
    ]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => '查询失败: ' . $e->getMessage()]);
}
?>