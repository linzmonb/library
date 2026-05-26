<?php
require_once '../db_config.php';

try {
    $stmt = $conn->query("SELECT DISTINCT category FROM books WHERE category IS NOT NULL ORDER BY category");
    $categories = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
    
    echo json_encode(['success' => true, 'categories' => $categories]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>