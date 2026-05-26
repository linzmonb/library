<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo json_encode(['success' => false, 'message' => '权限不足']);
    exit();
}

require_once '../db_config.php';

$id = isset($_POST['id']) ? $_POST['id'] : '';
$title = isset($_POST['title']) ? $_POST['title'] : '';
$author = isset($_POST['author']) ? $_POST['author'] : '';
$isbn = isset($_POST['isbn']) ? $_POST['isbn'] : '';
$category = isset($_POST['category']) ? $_POST['category'] : '';

if (empty($title) || empty($author) || empty($isbn) || empty($category)) {
    echo json_encode(['success' => false, 'message' => '请填写完整信息']);
    exit();
}

try {
    if (!empty($id)) {
        $stmt = $conn->prepare("UPDATE books SET title = :title, author = :author, isbn = :isbn, category = :category WHERE id = :id");
        $stmt->bindParam(':id', $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO books (title, author, isbn, category, status) VALUES (:title, :author, :isbn, :category, 'available')");
    }
    
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':author', $author);
    $stmt->bindParam(':isbn', $isbn);
    $stmt->bindParam(':category', $category);
    $stmt->execute();
    
    echo json_encode(['success' => true, 'message' => $id ? '修改成功' : '添加成功']);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => '保存失败: ' . $e->getMessage()]);
}
?>