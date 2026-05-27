<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit();
}

require_once '../db_config.php';

$id = isset($_POST['id']) ? $_POST['id'] : '';

if (empty($id)) {
    echo json_encode(['success' => false, 'message' => '请选择借阅记录']);
    exit();
}

if (!is_numeric($id)) {
    echo json_encode(['success' => false, 'message' => '借阅记录ID格式错误']);
    exit();
}

// 发送预约通知函数
function sendReservationNotification($conn, $book_id, $book_title) {
    // 获取该图书的所有预约用户
    $stmt = $conn->prepare("SELECT reader_id FROM reservation_records WHERE book_id = :book_id AND status = 1 ORDER BY created_at ASC");
    $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
    $stmt->execute();
    $reservation_users = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (!empty($reservation_users)) {
        $message_content = "您预约的《{$book_title}》已归还，请尽快借阅";
        
        foreach ($reservation_users as $reader_id) {
            // 插入消息通知
            $stmt = $conn->prepare("INSERT INTO notifications (reader_id, title, content, type, is_read) VALUES (:reader_id, :title, :content, 'reservation_available', 0)");
            $stmt->bindParam(':reader_id', $reader_id, PDO::PARAM_INT);
            $stmt->bindParam(':title', $book_title, PDO::PARAM_STR);
            $stmt->bindParam(':content', $message_content, PDO::PARAM_STR);
            $stmt->execute();
        }
        
        // 更新预约记录状态为已通知
        $stmt = $conn->prepare("UPDATE reservation_records SET status = 3 WHERE book_id = :book_id AND status = 1");
        $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
        $stmt->execute();
        
        return count($reservation_users);
    }
    
    return 0;
}

try {
    $conn->beginTransaction();
    
    // 获取借阅记录
    $stmt = $conn->prepare("SELECT br.*, b.title as book_title FROM borrow_records br JOIN books b ON br.book_id = b.id WHERE br.id = :id AND br.reader_id = :reader_id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':reader_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->execute();
    $borrow = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$borrow) {
        echo json_encode(['success' => false, 'message' => '借阅记录不存在']);
        exit();
    }
    
    if ($borrow['status'] != 1) {
        echo json_encode(['success' => false, 'message' => '该借阅记录已归还或已取消']);
        exit();
    }
    
    // 更新借阅记录状态为已归还
    $stmt = $conn->prepare("UPDATE borrow_records SET status = 2, return_date = NOW() WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    // 更新图书库存
    $stmt = $conn->prepare("UPDATE books SET available = available + 1 WHERE id = :book_id");
    $stmt->bindParam(':book_id', $borrow['book_id'], PDO::PARAM_INT);
    $stmt->execute();
    
    // 发送预约通知
    $notified_count = sendReservationNotification($conn, $borrow['book_id'], $borrow['book_title']);
    
    $conn->commit();
    
    $result = [
        'success' => true, 
        'message' => '归还成功',
        'data' => [
            'notified_users' => $notified_count
        ]
    ];
    
    if ($notified_count > 0) {
        $result['message'] .= "，已通知 {$notified_count} 位预约用户";
    }
    
    echo json_encode($result);
} catch(PDOException $e) {
    $conn->rollback();
    error_log('归还失败: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => '归还失败，请稍后重试']);
} catch(Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollback();
    }
    error_log('归还异常: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => '系统异常，请稍后重试']);
}
?>