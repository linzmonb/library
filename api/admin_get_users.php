<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => '未授权访问']);
    exit;
}

require_once 'config.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$perPage = 10;
$offset = ($page - 1) * $perPage;

try {
    $pdo = getDBConnection();
    
    $where = 'WHERE 1=1';
    $params = [];
    
    if (!empty($search)) {
        $where .= " AND (username LIKE ? OR real_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM readers $where");
    $stmt->execute($params);
    $total = (int)$stmt->fetch()['total'];
    $totalPages = ceil($total / $perPage);
    
    $stmt = $pdo->prepare("
        SELECT r.*,
               (SELECT COUNT(*) FROM borrow_records WHERE reader_id = r.id AND status IN (1, 3)) as currentBorrowCount,
               DATE_FORMAT(r.created_at, '%Y-%m-%d') as createdAt
        FROM readers r
        $where
        ORDER BY r.id DESC
        LIMIT ? OFFSET ?
    ");
    $params[] = $perPage;
    $params[] = $offset;
    $stmt->execute($params);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'users' => $users,
        'totalPages' => $totalPages,
        'currentPage' => $page
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => '数据库错误: ' . $e->getMessage()]);
}
?>
