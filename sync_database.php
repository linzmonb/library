<?php
// ========================================
// 数据库与 database.sql 同步脚本
// ========================================
// 使用方式：
// 1. 在浏览器访问：http://localhost/library_system/sync_database.php
// 2. 或在命令行：php sync_database.php
// ========================================

$host = 'localhost';
$username = 'root';
$password = '123456';
$dbname = 'library_system';
$output_file = __DIR__ . '/database.sql';

echo "========================================\n";
echo "  数据库同步工具\n";
echo "========================================\n\n";

try {
    $conn = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 选择数据库
    $conn->exec("USE `$dbname`");
    
    // 获取所有表
    $stmt = $conn->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "数据库表: " . implode(", ", $tables) . "\n\n";
    
    // 开始导出
    $sql_content = "-- ========================================\n";
    $sql_content .= "-- 图书馆管理系统 - 数据库导出\n";
    $sql_content .= "-- 数据库名: $dbname\n";
    $sql_content .= "-- 导出时间: " . date('Y-m-d H:i:s') . "\n";
    $sql_content .= "-- ========================================\n\n";
    $sql_content .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
    $sql_content .= "START TRANSACTION;\n";
    $sql_content .= "SET time_zone = \"+00:00\";\n\n";
    $sql_content .= "CREATE DATABASE IF NOT EXISTS `$dbname` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\n";
    $sql_content .= "USE `$dbname`;\n\n";
    
    foreach ($tables as $table) {
        echo "正在导出表: $table ... ";
        
        // 表结构
        $stmt = $conn->query("SHOW CREATE TABLE `$table`");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $sql_content .= "-- ========================================\n";
        $sql_content .= "-- 表结构: $table\n";
        $sql_content .= "-- ========================================\n";
        $sql_content .= "DROP TABLE IF EXISTS `$table`;\n";
        $sql_content .= $result['Create Table'] . ";\n\n";
        
        // 表数据
        $stmt = $conn->query("SELECT * FROM `$table`");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($rows) > 0) {
            $sql_content .= "-- ========================================\n";
            $sql_content .= "-- 表数据: $table (" . count($rows) . " 条记录)\n";
            $sql_content .= "-- ========================================\n";
            
            $columns = array_keys($rows[0]);
            $sql_content .= "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) VALUES\n";
            
            $values_arr = [];
            foreach ($rows as $row) {
                $vals = [];
                foreach ($row as $val) {
                    if ($val === null) {
                        $vals[] = "NULL";
                    } else {
                        $vals[] = $conn->quote($val);
                    }
                }
                $values_arr[] = "(" . implode(', ', $vals) . ")";
            }
            
            $sql_content .= implode(",\n", $values_arr) . ";\n\n";
        }
        
        echo "完成 (" . count($rows) . " 条)\n";
    }
    
    $sql_content .= "COMMIT;\n";
    
    // 写入文件
    file_put_contents($output_file, $sql_content);
    
    echo "\n========================================\n";
    echo "  ✅ 同步完成！\n";
    echo "========================================\n";
    echo "输出文件: $output_file\n";
    echo "文件大小: " . round(filesize($output_file) / 1024, 2) . " KB\n";
    echo "包含表: " . implode(", ", $tables) . "\n";
    
    // 快速验证
    echo "\n快速验证:\n";
    foreach ($tables as $table) {
        $stmt = $conn->query("SELECT COUNT(*) FROM `$table`");
        $count = $stmt->fetchColumn();
        echo "  $table: $count 条记录\n";
    }
    
} catch (PDOException $e) {
    echo "❌ 同步失败: " . $e->getMessage() . "\n";
    exit(1);
}
?>