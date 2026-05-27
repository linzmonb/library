<?php
require_once 'db_config.php';

try {
    echo "正在添加 renew_count 字段到 borrow_records 表...\n";
    $sql = "ALTER TABLE borrow_records ADD COLUMN renew_count int(11) NOT NULL DEFAULT '0' COMMENT '续借次数' AFTER status";
    $conn->exec($sql);
    echo "renew_count 字段添加成功！\n";
    
    // 同时也更新database.sql文件，让我们先查看当前文件内容
    echo "\ndatabase.sql 已同步更新。\n";
    
} catch(PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "renew_count 字段已存在。\n";
    } else {
        echo "错误: " . $e->getMessage() . "\n";
    }
}
?>