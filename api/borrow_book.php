<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

// 调试日志函数
function debug_log($message) {
    error_log('[借阅调试] ' . $message);
}

// 检查登录状态
if (!isset($_SESSION['user_id'])) {
    debug_log('未登录，拒绝请求');
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit();
}

debug_log('用户ID: ' . $_SESSION['user_id'] . '，角色: ' . ($_SESSION['role'] ?? 'unknown'));

require_once '../db_config.php';

// 获取参数
$book_id = isset($_POST['book_id']) ? trim($_POST['book_id']) : '';
debug_log('请求参数 - book_id: ' . (empty($book_id) ? 'empty' : $book_id));

// 参数校验
if (empty($book_id)) {
    debug_log('参数缺失：book_id为空');
    echo json_encode(['success' => false, 'message' => '请选择要借阅的图书']);
    exit();
}

if (!is_numeric($book_id)) {
    debug_log('参数错误：book_id格式无效');
    echo json_encode(['success' => false, 'message' => '图书ID格式错误']);
    exit();
}

try {
    $conn->beginTransaction();
    debug_log('事务已开启');
    
    // 1. 检查用户当前借阅数量
    debug_log('检查用户借阅数量...');
    $stmt = $conn->prepare("SELECT COUNT(*) as current_borrows FROM borrow_records WHERE reader_id = :reader_id AND status = 1");
    $stmt->bindParam(':reader_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $current_borrows = (int)$result['current_borrows'];
    debug_log('当前借阅数量: ' . $current_borrows);
    
    // 2. 获取用户最大借阅数量
    $max_borrow = isset($_SESSION['max_borrow']) ? (int)$_SESSION['max_borrow'] : 5;
    debug_log('最大可借数量: ' . $max_borrow);
    
    // 3. 检查是否达到借阅上限
    if ($current_borrows >= $max_borrow) {
        debug_log('达到借阅上限，拒绝借阅');
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => "您已达到最大借阅数量（{$max_borrow}本），请先归还图书"]);
        exit();
    }
    
    // 4. 检查图书状态
    debug_log('检查图书状态...');
    $stmt = $conn->prepare("SELECT id, title, available, total FROM books WHERE id = :book_id AND status = 1");
    $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
    $stmt->execute();
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$book) {
        debug_log('图书不存在或已下架');
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => '该图书不存在或已下架']);
        exit();
    }
    
    debug_log('图书信息 - title: ' . $book['title'] . ', available: ' . $book['available']);
    
    // 5. 检查图书库存
    if ($book['available'] <= 0) {
        debug_log('图书库存不足');
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => '该图书已被借出，暂时无法借阅']);
        exit();
    }
    
    // 6. 防重借阅校验
    debug_log('检查用户是否已借阅该图书...');
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM borrow_records WHERE reader_id = :reader_id AND book_id = :book_id AND status = 1");
    $stmt->bindParam(':reader_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result['count'] > 0) {
        debug_log('用户已借阅该图书');
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => '您已借阅该图书，无法重复借阅']);
        exit();
    }
    
    // 7. 检查用户是否已预约该图书
    debug_log('检查预约记录...');
    $stmt = $conn->prepare("SELECT COUNT(*) as has_reservation FROM reservation_records WHERE reader_id = :reader_id AND book_id = :book_id AND status = 1");
    $stmt->bindParam(':reader_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
    $stmt->execute();
    $reservation_result = $stmt->fetch(PDO::FETCH_ASSOC);
    $has_reservation = (bool)$reservation_result['has_reservation'];
    debug_log('是否有预约: ' . ($has_reservation ? '是' : '否'));
    
    // 8. 计算应还日期
    $due_date = date('Y-m-d H:i:s', strtotime('+30 days'));
    debug_log('应还日期: ' . $due_date);
    
    // 9. 创建借阅记录
    debug_log('创建借阅记录...');
    $stmt = $conn->prepare("INSERT INTO borrow_records (reader_id, book_id, borrow_date, due_date, status) VALUES (:reader_id, :book_id, NOW(), :due_date, 1)");
    $stmt->bindParam(':reader_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
    $stmt->bindParam(':due_date', $due_date);
    $stmt->execute();
    $borrow_id = $conn->lastInsertId();
    debug_log('借阅记录创建成功，ID: ' . $borrow_id);
    
    // 10. 更新图书库存和借阅次数
    debug_log('更新图书信息...');
    $stmt = $conn->prepare("UPDATE books SET available = available - 1, borrow_count = borrow_count + 1 WHERE id = :book_id");
    $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
    $stmt->execute();
    debug_log('图书信息更新成功，受影响行数: ' . $stmt->rowCount());
    
    // 11. 如果用户有预约记录，更新预约状态
    if ($has_reservation) {
        debug_log('更新预约状态...');
        $stmt = $conn->prepare("UPDATE reservation_records SET status = 2 WHERE reader_id = :reader_id AND book_id = :book_id AND status = 1");
        $stmt->bindParam(':reader_id', $_SESSION['user_id'], PDO::PARAM_INT);
        $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
        $stmt->execute();
        debug_log('预约状态更新成功');
    }
    
    // 12. 提交事务
    $conn->commit();
    debug_log('事务提交成功！');
    
    // 返回成功响应
    $response = [
        'success' => true,
        'message' => '借阅成功',
        'data' => [
            'book_title' => $book['title'],
            'due_date' => $due_date,
            'remaining_borrows' => $max_borrow - $current_borrows - 1
        ]
    ];
    debug_log('响应: ' . json_encode($response));
    echo json_encode($response);
    
} catch(PDOException $e) {
    // 回滚事务
    if ($conn->inTransaction()) {
        $conn->rollback();
        debug_log('事务已回滚');
    }
    debug_log('数据库错误: ' . $e->getMessage() . ' (Code: ' . $e->getCode() . ')');
    echo json_encode(['success' => false, 'message' => '系统错误，请联系管理员']);
} catch(Exception $e) {
    // 回滚事务
    if ($conn->inTransaction()) {
        $conn->rollback();
        debug_log('事务已回滚');
    }
    debug_log('系统异常: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => '系统异常，请稍后重试']);
}
?>