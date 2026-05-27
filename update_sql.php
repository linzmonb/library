<?php
// 更新所有INSERT语句添加borrow_count字段
$sql_file = 'database.sql';
$content = file_get_contents($sql_file);

// 匹配INSERT语句的行，在available后面添加borrow_count
$pattern = "/(\d+', '\d+', '[^']+', '[^']+', '[^']+', '[^']+', '(\d+)', '(\d+)', ')/";
$replacement = "$10, '";

$content = preg_replace($pattern, $replacement, $content);

file_put_contents($sql_file, $content);
echo "database.sql文件已更新\n";
?>