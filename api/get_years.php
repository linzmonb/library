<?php
require_once '../db_config.php';

try {
    $stmt = $conn->query("SELECT DISTINCT publish_year FROM books WHERE publish_year IS NOT NULL ORDER BY publish_year DESC");
    $years = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
    
    echo json_encode(['success' => true, 'years' => $years]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>