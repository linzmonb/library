<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

// 检查登录状态
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit();
}

require_once '../db_config.php';

// 获取参数
$book_id = isset($_POST['book_id']) ? trim($_POST['book_id']) : '';

// 参数校验
if (empty($book_id)) {
    echo json_encode(['success' => false, 'message' => '请选择要借阅的图书']);
    exit();
}

if (!is_numeric($book_id)) {
    echo json_encode(['success' => false, 'message' => '图书ID格式错误']);
    exit();
}

try {
    $conn->beginTransaction();
    
    // 检查用户当前借阅数量
    $stmt = $conn->prepare("SELECT COUNT(*) as current_borrows FROM borrow_records WHERE reader_id = :reader_id AND status = 1");
    $stmt->bindParam(':reader_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $current_borrows = (int)$result['current_borrows'];
    
    // 获取用户最大借阅数量
    $max_borrow = isset($_SESSION['max_borrow']) ? (int)$_SESSION['max_borrow'] : 5;
    
    // 检查是否达到借阅上限
    if ($current_borrows >= $max_borrow) {
        echo json_encode(['success' => false, 'message' => "已达到最大借阅数量（{$max_borrow}本），请先归还部分图书"]);
        exit();
    }
    
    // 检查图书状态（同时获取图书信息）
    $stmt = $conn->prepare("SELECT id, title, available, total FROM books WHERE id = :book_id AND status = 1");
    $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
    $stmt->execute();
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$book) {
        echo json_encode(['success' => false, 'message' => '该图书不存在或已下架']);
        exit();
    }
    
    if ($book['available'] <= 0) {
        echo json_encode(['success' => false, 'message' => '该图书当前暂无库存，无法借阅']);
        exit();
    }
    
    // 防重借阅校验：检查用户是否已借阅该图书（未归还）
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM borrow_records WHERE reader_id = :reader_id AND book_id = :book_id AND status = 1");
    $stmt->bindParam(':reader_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result['count'] > 0) {
        echo json_encode(['success' => false, 'message' => '您已借阅该图书，无法重复借阅']);
        exit();
    }
    
    // 检查用户是否已预约该图书（如果已预约则允许借阅）
    $stmt = $conn->prepare("SELECT COUNT(*) as has_reservation FROM reservation_records WHERE reader_id = :reader_id AND book_id = :book_id AND status = 1");
    $stmt->bindParam(':reader_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
    $stmt->execute();
    $reservation_result = $stmt->fetch(PDO::FETCH_ASSOC);
    $has_reservation = (bool)$reservation_result['has_reservation'];
    
    // 计算应还日期（30天后）
    $due_date = date('Y-m-d H:i:s', strtotime('+30 days'));
    
    // 创建借阅记录
    $stmt = $conn->prepare("INSERT INTO borrow_records (reader_id, book_id, borrow_date, due_date, status) VALUES (:reader_id, :book_id, NOW(), :due_date, 1)");
    $stmt->bindParam(':reader_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
    $stmt->bindParam(':due_date', $due_date);
    $stmt->execute();
    
    // 更新图书可借数量
    $stmt = $conn->prepare("UPDATE books SET available = available - 1, borrow_count = borrow_count + 1 WHERE id = :book_id");
    $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
    $stmt->execute();
    
    // 如果用户有预约记录，更新预约状态为已借阅
    if ($has_reservation) {
        $stmt = $conn->prepare("UPDATE reservation_records SET status = 2 WHERE reader_id = :reader_id AND book_id = :book_id AND status = 1");
        $stmt->bindParam(':reader_id', $_SESSION['user_id'], PDO::PARAM_INT);
        $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
        $stmt->execute();
    }
    
    $conn->commit();
    
    echo json_encode([
        'success' => true, 
        'message' => '借阅成功',
        'data' => [
            'book_title' => $book['title'],
            'due_date' => $due_date,
            'remaining_borrows' => $max_borrow - $current_borrows - 1
        ]
    ]);
} catch(PDOException $e) {
    $conn->rollback();
    // 记录错误日志
    error_log('借阅失败: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => '借阅失败，请稍后重试']);
} catch(Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollback();
    }
    error_log('借阅异常: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => '系统异常，请稍后重试']);
}
?>