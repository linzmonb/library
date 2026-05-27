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
$category = isset($_GET['category']) ? $_GET['category'] : '';
$perPage = 10;
$offset = ($page - 1) * $perPage;

try {
    $pdo = getDBConnection();
    
    $where = 'WHERE 1=1';
    $params = [];
    
    if (!empty($search)) {
        $where .= " AND (title LIKE ? OR author LIKE ? OR isbn LIKE ?)";
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    if (!empty($category)) {
        $where .= " AND category = ?";
        $params[] = $category;
    }
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM books $where");
    $stmt->execute($params);
    $total = (int)$stmt->fetch()['total'];
    $totalPages = ceil($total / $perPage);
    
    $stmt = $pdo->prepare("SELECT * FROM books $where ORDER BY id DESC LIMIT ? OFFSET ?");
    $params[] = $perPage;
    $params[] = $offset;
    $stmt->execute($params);
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stmt = $pdo->query("SELECT DISTINCT category FROM books ORDER BY category");
    $categories = array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'category');
    
    echo json_encode([
        'success' => true,
        'books' => $books,
        'categories' => $categories,
        'totalPages' => $totalPages,
        'currentPage' => $page
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => '数据库错误: ' . $e->getMessage()]);
}
?>
