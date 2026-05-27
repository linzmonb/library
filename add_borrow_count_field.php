<?php
require_once 'db_config.php';

try {
    // 检查borrow_count字段是否已存在
    $stmt = $conn->prepare("SHOW COLUMNS FROM books LIKE 'borrow_count'");
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        echo "正在添加 borrow_count 字段...\n";
        $sql = "ALTER TABLE books ADD COLUMN borrow_count int(11) NOT NULL DEFAULT '0' COMMENT '借阅次数' AFTER available";
        $conn->exec($sql);
        echo "borrow_count 字段添加成功！\n";
    } else {
        echo "borrow_count 字段已存在，无需添加。\n";
    }
    
    // 也检查一下return_book.php是否需要这个字段
    echo "\n检查完成！\n";
    
} catch(PDOException $e) {
    echo "错误: " . $e->getMessage() . "\n";
}
?>