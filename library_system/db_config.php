<?php
// 数据库配置
$host = 'localhost';
$username = 'root';
$password = '123456';
$dbname = 'library_system';
$port = 3306;

try {
    $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // 记录详细的连接错误
    error_log('数据库连接失败: ' . $e->getMessage());
    die(json_encode(['success' => false, 'message' => '数据库连接失败，请联系管理员']));
}
?>