<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => '未授权访问']);
    exit;
}

require_once 'config.php';

try {
    $pdo = getDBConnection();
    
    $stats = [];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM books");
    $stats['totalBooks'] = (int)$stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT SUM(available) as available FROM books");
    $stats['availableBooks'] = (int)$stmt->fetch()['available'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as borrowed FROM borrow_records WHERE status IN (1, 3)");
    $stats['borrowedBooks'] = (int)$stmt->fetch()['borrowed'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as overdue FROM borrow_records WHERE status = 3");
    $stats['overdueBooks'] = (int)$stmt->fetch()['overdue'];
    
    $stmt = $pdo->query("
        SELECT DATE_FORMAT(borrow_date, '%Y-%m') as month, COUNT(*) as count 
        FROM borrow_records 
        WHERE borrow_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
        GROUP BY DATE_FORMAT(borrow_date, '%Y-%m')
        ORDER BY month
    ");
    $monthlyData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stats['monthlyData'] = array_map(function($item) {
        return [
            'month' => substr($item['month'], 5) . '月',
            'count' => (int)$item['count']
        ];
    }, $monthlyData);
    
    $stmt = $pdo->query("
        SELECT category, COUNT(*) as count 
        FROM books 
        GROUP BY category 
        ORDER BY count DESC
        LIMIT 6
    ");
    $stats['categories'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stmt = $pdo->query("
        SELECT br.*, b.title as bookTitle, r.real_name as realName,
               DATE_FORMAT(br.borrow_date, '%Y-%m-%d') as borrowDate,
               DATE_FORMAT(br.due_date, '%Y-%m-%d') as dueDate
        FROM borrow_records br
        JOIN books b ON br.book_id = b.id
        JOIN readers r ON br.reader_id = r.id
        ORDER BY br.borrow_date DESC
        LIMIT 10
    ");
    $recentBorrows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'stats' => $stats,
        'recentBorrows' => $recentBorrows
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => '数据库错误: ' . $e->getMessage()]);
}
?>
