<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => '未授权访问']);
    exit;
}

require_once 'config.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$status = isset($_GET['status']) ? $_GET['status'] : '';
$perPage = 10;
$offset = ($page - 1) * $perPage;

try {
    $pdo = getDBConnection();
    
    $where = 'WHERE 1=1';
    $params = [];
    
    if (!empty($status)) {
        $where .= " AND br.status = ?";
        $params[] = $status;
    }
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM borrow_records br $where");
    $stmt->execute($params);
    $total = (int)$stmt->fetch()['total'];
    $totalPages = ceil($total / $perPage);
    
    $stmt = $pdo->prepare("
        SELECT br.*, b.title as bookTitle, r.real_name as realName,
               DATE_FORMAT(br.borrow_date, '%Y-%m-%d') as borrowDate,
               DATE_FORMAT(br.due_date, '%Y-%m-%d') as dueDate,
               DATE_FORMAT(br.return_date, '%Y-%m-%d') as returnDate
        FROM borrow_records br
        JOIN books b ON br.book_id = b.id
        JOIN readers r ON br.reader_id = r.id
        $where
        ORDER BY br.borrow_date DESC
        LIMIT ? OFFSET ?
    ");
    $params[] = $perPage;
    $params[] = $offset;
    $stmt->execute($params);
    $borrows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'borrows' => $borrows,
        'totalPages' => $totalPages,
        'currentPage' => $page
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => '数据库错误: ' . $e->getMessage()]);
}
?>
