<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => '未授权访问']);
    exit;
}

require_once 'config.php';

$data = json_decode(file_get_contents('php://input'), true);

$id = isset($data['bookId']) ? (int)$data['bookId'] : 0;
$title = $data['bookTitle'] ?? '';
$author = $data['bookAuthor'] ?? '';
$isbn = $data['bookIsbn'] ?? '';
$category = $data['bookCategory'] ?? '';
$location = $data['bookLocation'] ?? '';
$total = (int)($data['bookTotal'] ?? 0);
$publishYear = !empty($data['bookPublishYear']) ? (int)$data['bookPublishYear'] : null;
$publisher = $data['bookPublisher'] ?? '';
$description = $data['bookDescription'] ?? '';

try {
    $pdo = getDBConnection();
    
    if ($id > 0) {
        $stmt = $pdo->prepare("
            UPDATE books 
            SET title = ?, author = ?, isbn = ?, category = ?, location = ?, 
                total = ?, publish_year = ?, publisher = ?, description = ?
            WHERE id = ?
        ");
        $stmt->execute([$title, $author, $isbn, $category, $location, $total, $publishYear, $publisher, $description, $id]);
        $message = '图书更新成功';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO books (title, author, isbn, category, location, total, available, publish_year, publisher, description)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$title, $author, $isbn, $category, $location, $total, $total, $publishYear, $publisher, $description]);
        $message = '图书添加成功';
    }
    
    echo json_encode(['success' => true, 'message' => $message]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => '数据库错误: ' . $e->getMessage()]);
}
?>
