<?php
session_start();
require_once '../db_config.php';

header('Content-Type: application/json; charset=UTF-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    $stmt = $conn->prepare("SELECT rr.*, b.title as book_title FROM reservation_records rr JOIN books b ON rr.book_id = b.id WHERE rr.reader_id = :reader_id ORDER BY rr.reserve_date DESC");
    $stmt->bindParam(':reader_id', $user_id);
    $stmt->execute();
    
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 计算每个预约的排队位置
    foreach ($reservations as &$reservation) {
        if ($reservation['status'] == 1) {
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM reservation_records WHERE book_id = :book_id AND status = 1 ORDER BY reserve_date ASC");
            $stmt->bindParam(':book_id', $reservation['book_id']);
            $stmt->execute();
            $total_waiting = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM reservation_records WHERE book_id = :book_id AND status = 1 AND reserve_date <= :reserve_date AND id < :id");
            $stmt->bindParam(':book_id', $reservation['book_id']);
            $stmt->bindParam(':reserve_date', $reservation['reserve_date']);
            $stmt->bindParam(':id', $reservation['id']);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $reservation['queue_position'] = $result['count'] + 1;
        } else {
            $reservation['queue_position'] = 0;
        }
    }
    
    echo json_encode(['success' => true, 'reservations' => $reservations]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>