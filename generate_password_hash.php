<?php
// ========================================
// 密码哈希生成工具
// 用于生成测试账号的加密密码
// ========================================

// 生成密码哈希
function generatePasswordHash($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// 验证密码
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// 测试账号密码
$testPasswords = [
    'reader' => 'lzmnb',
    'admin' => 'adminnb666'
];

echo "========================================\n";
echo "密码哈希生成工具\n";
echo "========================================\n\n";

foreach ($testPasswords as $username => $password) {
    $hash = generatePasswordHash($password);
    echo "账号: {$username}\n";
    echo "密码: {$password}\n";
    echo "哈希值: {$hash}\n";
    echo "验证结果: " . (verifyPassword($password, $hash) ? '成功' : '失败') . "\n";
    echo "\n";
}

// 生成SQL插入语句
echo "========================================\n";
echo "SQL插入语句\n";
echo "========================================\n\n";

echo "-- 读者账号 (reader/lzmnb)\n";
$readerHash = generatePasswordHash('lzmnb');
echo "INSERT INTO `readers` (`username`, `password`, `real_name`, `phone`, `max_borrow`, `status`) VALUES\n";
echo "('reader', '{$readerHash}', '测试读者', '13800138000', 5, 1);\n\n";

echo "-- 管理员账号 (admin/adminnb666)\n";
$adminHash = generatePasswordHash('adminnb666');
echo "INSERT INTO `admins` (`username`, `password`, `real_name`, `status`) VALUES\n";
echo "('admin', '{$adminHash}', '系统管理员', 1);\n";

// 生成完整的初始数据SQL文件
$sqlContent = <<<'SQL'
-- ========================================
-- 初始数据插入（使用正确的密码哈希）
-- ========================================

-- 插入测试读者账号 (reader/lzmnb)
-- 密码使用 PHP password_hash() 加密
SQL;

$sqlContent .= "\nINSERT INTO `readers` (`username`, `password`, `real_name`, `phone`, `max_borrow`, `status`) VALUES\n";
$sqlContent .= "('reader', '{$readerHash}', '测试读者', '13800138000', 5, 1);\n\n";

$sqlContent .= "-- 插入管理员账号 (admin/adminnb666)\n";
$sqlContent .= "-- 密码使用 PHP password_hash() 加密\n";
$sqlContent .= "INSERT INTO `admins` (`username`, `password`, `real_name`, `status`) VALUES\n";
$sqlContent .= "('admin', '{$adminHash}', '系统管理员', 1);\n";

// 保存到文件
file_put_contents('initial_data.sql', $sqlContent);

echo "\n========================================\n";
echo "已生成 initial_data.sql 文件\n";
echo "========================================\n";
?>