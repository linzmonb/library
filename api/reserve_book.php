<?php
session_start();
require_once '../db_config.php';

header('Content-Type: application/json; charset=UTF-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit();
}

if (!isset($_POST['book_id'])) {
    echo json_encode(['success' => false, 'message' => '缺少图书ID']);
    exit();
}

$user_id = $_SESSION['user_id'];
$book_id = $_POST['book_id'];

try {
    $conn->beginTransaction();
    
    // 检查图书是否存在
    $stmt = $conn->prepare("SELECT title, available FROM books WHERE id = :book_id AND status = 1");
    $stmt->bindParam(':book_id', $book_id);
    $stmt->execute();
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$book) {
        echo json_encode(['success' => false, 'message' => '该图书不存在或已下架']);
        exit();
    }
    
    // 检查是否已经预约过（状态为1或3的预约记录）
    $stmt = $conn->prepare("SELECT id, status FROM reservation_records WHERE reader_id = :reader_id AND book_id = :book_id AND status IN (1, 3)");
    $stmt->bindParam(':reader_id', $user_id);
    $stmt->bindParam(':book_id', $book_id);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($reservation['status'] == 1) {
            echo json_encode(['success' => false, 'message' => '您已经预约过这本书']);
        } else {
            echo json_encode(['success' => false, 'message' => '您已收到该书可借阅的通知，请直接借阅']);
        }
        exit();
    }
    
    // 获取当前排队位置
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM reservation_records WHERE book_id = :book_id AND status = 1");
    $stmt->bindParam(':book_id', $book_id);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $queue_position = $result['count'] + 1;
    
    // 创建预约记录（包含预约日期）
    $stmt = $conn->prepare("INSERT INTO reservation_records (reader_id, book_id, reserve_date, status) VALUES (:reader_id, :book_id, NOW(), 1)");
    $stmt->bindParam(':reader_id', $user_id);
    $stmt->bindParam(':book_id', $book_id);
    $stmt->execute();
    
    $conn->commit();
    
    echo json_encode([
        'success' => true, 
        'message' => '预约成功，当前排队第 ' . $queue_position . ' 位', 
        'queue_position' => $queue_position,
        'book_title' => $book['title']
    ]);
} catch(PDOException $e) {
    $conn->rollBack();
    error_log('预约失败: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => '预约失败，请稍后重试']);
}
?>