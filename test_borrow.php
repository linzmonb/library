<?php
session_start();
require_once 'db_config.php';

echo "=== 图书馆系统借阅功能测试 ===\n\n";

// 1. 检查会话
echo "1. 检查会话状态\n";
if (!isset($_SESSION['user_id'])) {
    // 临时设置测试用户ID
    $_SESSION['user_id'] = 1;
    echo "   - 设置测试用户ID: 1\n";
}
echo "   - 用户ID: " . $_SESSION['user_id'] . "\n\n";

// 2. 检查数据库连接
echo "2. 检查数据库连接\n";
if (!$conn) {
    die("   - 数据库连接失败\n");
}
echo "   - 数据库连接成功\n\n";

// 3. 检查books表字段
echo "3. 检查books表字段\n";
$stmt = $conn->prepare("DESCRIBE books");
$stmt->execute();
$fields = $stmt->fetchAll(PDO::FETCH_ASSOC);
$has_borrow_count = false;
foreach ($fields as $field) {
    if ($field['Field'] === 'borrow_count') {
        $has_borrow_count = true;
        break;
    }
}
echo "   - borrow_count字段: " . ($has_borrow_count ? "存在 ✓" : "不存在 ✗") . "\n\n";

// 4. 检查borrow_records表字段
echo "4. 检查borrow_records表字段\n";
$stmt = $conn->prepare("DESCRIBE borrow_records");
$stmt->execute();
$fields = $stmt->fetchAll(PDO::FETCH_ASSOC);
$has_renew_count = false;
foreach ($fields as $field) {
    if ($field['Field'] === 'renew_count') {
        $has_renew_count = true;
        break;
    }
}
echo "   - renew_count字段: " . ($has_renew_count ? "存在 ✓" : "不存在 ✗") . "\n\n";

// 5. 获取一本可借的书
echo "5. 检查可借图书\n";
$stmt = $conn->prepare("SELECT id, title, available FROM books WHERE available > 0 LIMIT 1");
$stmt->execute();
$book = $stmt->fetch(PDO::FETCH_ASSOC);
if ($book) {
    echo "   - 找到可借图书: {$book['title']} (ID: {$book['id']}, 可借: {$book['available']})\n\n";
} else {
    echo "   - 无可用图书\n\n";
}

// 6. 检查用户已借数量
echo "6. 检查用户借阅记录\n";
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM borrow_records WHERE reader_id = ? AND status = 1");
$stmt->execute([$_SESSION['user_id']]);
$borrow_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
echo "   - 用户当前已借: {$borrow_count} 本\n\n";

echo "=== 检查完成 ===\n";
echo "系统已准备就绪，可以进行借阅操作\n";
?>