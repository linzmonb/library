<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

require_once '../db_config.php';

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$year = isset($_GET['year']) ? $_GET['year'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'title';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

// 验证排序字段
$allowed_sorts = ['title', 'publish_year', 'borrow_count', 'created_at'];
if (!in_array($sort, $allowed_sorts)) {
    $sort = 'title';
}

$offset = ($page - 1) * $limit;

try {
    // 构建查询条件
    $sql = "SELECT * FROM books WHERE status = 1";
    $params = [];
    
    if (!empty($keyword)) {
        $sql .= " AND (title LIKE :keyword OR author LIKE :keyword OR isbn LIKE :keyword)";
        $params[':keyword'] = '%' . $keyword . '%';
    }
    
    if (!empty($category)) {
        $sql .= " AND category = :category";
        $params[':category'] = $category;
    }
    
    if (!empty($status)) {
        if ($status == 'available') {
            $sql .= " AND available > 0";
        } else if ($status == 'borrowed') {
            $sql .= " AND available = 0";
        }
    }
    
    if (!empty($year)) {
        $sql .= " AND publish_year = :year";
        $params[':year'] = $year;
    }
    
    // 添加排序
    $sql .= " ORDER BY " . $sort . " ASC";
    
    // 获取总数
    $count_sql = str_replace("SELECT *", "SELECT COUNT(*) as total", $sql);
    $stmt = $conn->prepare($count_sql);
    foreach ($params as $key => &$value) {
        $stmt->bindParam($key, $value);
    }
    $stmt->execute();
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // 添加分页
    $sql .= " LIMIT :limit OFFSET :offset";
    $stmt = $conn->prepare($sql);
    foreach ($params as $key => &$value) {
        $stmt->bindParam($key, $value);
    }
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 转换状态字段为前端需要的格式
    foreach ($books as &$book) {
        $book['status'] = $book['available'] > 0 ? 'available' : 'borrowed';
    }
    
    // 获取统计信息
    $stats_stmt = $conn->query("SELECT COUNT(*) as total, SUM(available > 0) as available, SUM(available = 0) as borrowed FROM books WHERE status = 1");
    $stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'books' => $books, 'total' => $total, 'stats' => $stats]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => '查询失败: ' . $e->getMessage()]);
}
?>