<?php
// ========================================
// 图书馆管理系统 - 数据库配置示例
// ========================================
// 将此文件复制为 db_config.php 并修改配置
// ========================================

// 数据库连接配置
$host = 'localhost';
$username = 'root';
$password = 'your_password';
$dbname = 'library_system';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die('数据库连接失败: ' . $e->getMessage());
}
?>