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
    echo json_encode(['success' => false, 'message' => '请选择图书']);
    exit();
}

try {
    $stmt = $conn->prepare("SELECT status FROM books WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$book) {
        echo json_encode(['success' => false, 'message' => '图书不存在']);
        exit();
    }
    
    if ($book['status'] === 'borrowed') {
        echo json_encode(['success' => false, 'message' => '该图书已借出，无法删除']);
        exit();
    }
    
    $stmt = $conn->prepare("DELETE FROM books WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    echo json_encode(['success' => true, 'message' => '删除成功']);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => '删除失败: ' . $e->getMessage()]);
}
?>