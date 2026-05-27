<?php
// ========================================
// 图书馆管理系统 - 数据库一键安装脚本
// ========================================

// 数据库配置
$host = 'localhost';
$username = 'root';
$password = '123456';
$dbname = 'library_system';

echo "========================================\n";
echo "图书馆管理系统 - 数据库安装向导\n";
echo "========================================\n\n";

// 步骤1: 连接MySQL服务器
echo "[步骤 1/5] 连接MySQL服务器...\n";
try {
    $conn = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ MySQL服务器连接成功\n\n";
} catch(PDOException $e) {
    echo "✗ MySQL服务器连接失败: " . $e->getMessage() . "\n";
    echo "请检查数据库配置是否正确\n";
    exit(1);
}

// 步骤2: 创建数据库
echo "[步骤 2/5] 创建数据库 {$dbname}...\n";
try {
    $conn->exec("DROP DATABASE IF EXISTS `{$dbname}`");
    $conn->exec("CREATE DATABASE `{$dbname}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✓ 数据库创建成功\n\n";
} catch(PDOException $e) {
    echo "✗ 数据库创建失败: " . $e->getMessage() . "\n";
    exit(1);
}

// 步骤3: 选择数据库
echo "[步骤 3/5] 选择数据库...\n";
try {
    $conn->exec("USE `{$dbname}`");
    echo "✓ 数据库选择成功\n\n";
} catch(PDOException $e) {
    echo "✗ 数据库选择失败: " . $e->getMessage() . "\n";
    exit(1);
}

// 步骤4: 创建数据表
echo "[步骤 4/5] 创建数据表...\n";

$tables = [
    'readers' => "
        CREATE TABLE `readers` (
          `id` INT NOT NULL AUTO_INCREMENT COMMENT '读者ID，主键',
          `username` VARCHAR(50) NOT NULL COMMENT '账号',
          `password` VARCHAR(255) NOT NULL COMMENT '密码（加密存储）',
          `real_name` VARCHAR(50) DEFAULT NULL COMMENT '真实姓名',
          `phone` VARCHAR(11) DEFAULT NULL COMMENT '手机号',
          `max_borrow` INT DEFAULT 5 COMMENT '最大可借数量',
          `status` TINYINT DEFAULT 1 COMMENT '账号状态（1正常/0禁用）',
          `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '注册时间',
          `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '信息更新时间',
          PRIMARY KEY (`id`),
          UNIQUE KEY `uk_username` (`username`),
          KEY `idx_phone` (`phone`),
          KEY `idx_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='读者表'
    ",
    'admins' => "
        CREATE TABLE `admins` (
          `id` INT NOT NULL AUTO_INCREMENT COMMENT '管理员ID，主键',
          `username` VARCHAR(50) NOT NULL COMMENT '账号',
          `password` VARCHAR(255) NOT NULL COMMENT '密码（加密存储）',
          `real_name` VARCHAR(50) DEFAULT NULL COMMENT '真实姓名',
          `status` TINYINT DEFAULT 1 COMMENT '账号状态（1正常/0禁用）',
          `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
          `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
          PRIMARY KEY (`id`),
          UNIQUE KEY `uk_username` (`username`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='管理员表'
    ",
    'books' => "
        CREATE TABLE `books` (
          `id` INT NOT NULL AUTO_INCREMENT COMMENT '图书ID，主键',
          `isbn` VARCHAR(20) NOT NULL COMMENT 'ISBN号',
          `title` VARCHAR(100) NOT NULL COMMENT '书名',
          `author` VARCHAR(50) NOT NULL COMMENT '作者',
          `category` VARCHAR(30) NOT NULL COMMENT '分类',
          `location` VARCHAR(50) NOT NULL COMMENT '馆藏位置',
          `total` INT NOT NULL DEFAULT 0 COMMENT '馆藏总数',
          `available` INT NOT NULL DEFAULT 0 COMMENT '可借阅数量',
          `publish_year` INT DEFAULT NULL COMMENT '出版年份',
          `publisher` VARCHAR(100) DEFAULT NULL COMMENT '出版社',
          `description` TEXT DEFAULT NULL COMMENT '图书简介',
          `cover_image` VARCHAR(255) DEFAULT NULL COMMENT '封面图片路径',
          `status` TINYINT DEFAULT 1 COMMENT '图书状态（1可借阅/0下架）',
          `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '录入时间',
          `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
          PRIMARY KEY (`id`),
          UNIQUE KEY `uk_isbn` (`isbn`),
          KEY `idx_title` (`title`),
          KEY `idx_author` (`author`),
          KEY `idx_category` (`category`),
          KEY `idx_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='图书表'
    ",
    'borrow_records' => "
        CREATE TABLE `borrow_records` (
          `id` INT NOT NULL AUTO_INCREMENT COMMENT '借阅记录ID，主键',
          `reader_id` INT NOT NULL COMMENT '读者ID',
          `book_id` INT NOT NULL COMMENT '图书ID',
          `borrow_date` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '借阅日期',
          `due_date` DATETIME NOT NULL COMMENT '应还日期',
          `return_date` DATETIME DEFAULT NULL COMMENT '归还日期',
          `status` TINYINT DEFAULT 1 COMMENT '状态（1借阅中/2已归还/3逾期）',
          `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '记录创建时间',
          PRIMARY KEY (`id`),
          KEY `idx_reader_id` (`reader_id`),
          KEY `idx_book_id` (`book_id`),
          KEY `idx_status` (`status`),
          KEY `idx_borrow_date` (`borrow_date`),
          KEY `idx_due_date` (`due_date`),
          CONSTRAINT `fk_borrow_reader` FOREIGN KEY (`reader_id`) REFERENCES `readers` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_borrow_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='借阅记录表'
    ",
    'reservation_records' => "
        CREATE TABLE `reservation_records` (
          `id` INT NOT NULL AUTO_INCREMENT COMMENT '预约记录ID，主键',
          `reader_id` INT NOT NULL COMMENT '读者ID',
          `book_id` INT NOT NULL COMMENT '图书ID',
          `reserve_date` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '预约日期',
          `status` TINYINT DEFAULT 1 COMMENT '状态（1预约中/2已借阅/3已取消）',
          `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '记录创建时间',
          PRIMARY KEY (`id`),
          KEY `idx_reader_id` (`reader_id`),
          KEY `idx_book_id` (`book_id`),
          KEY `idx_status` (`status`),
          KEY `idx_reserve_date` (`reserve_date`),
          CONSTRAINT `fk_reserve_reader` FOREIGN KEY (`reader_id`) REFERENCES `readers` (`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_reserve_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='预约记录表'
    ",
    'notifications' => "
        CREATE TABLE `notifications` (
          `id` INT NOT NULL AUTO_INCREMENT COMMENT '通知ID，主键',
          `reader_id` INT NOT NULL COMMENT '读者ID',
          `type` VARCHAR(20) NOT NULL COMMENT '通知类型（borrow/return/overdue/reserve）',
          `title` VARCHAR(100) NOT NULL COMMENT '通知标题',
          `content` TEXT NOT NULL COMMENT '通知内容',
          `is_read` TINYINT DEFAULT 0 COMMENT '是否已读（0未读/1已读）',
          `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
          PRIMARY KEY (`id`),
          KEY `idx_reader_id` (`reader_id`),
          KEY `idx_is_read` (`is_read`),
          KEY `idx_created_at` (`created_at`),
          CONSTRAINT `fk_notification_reader` FOREIGN KEY (`reader_id`) REFERENCES `readers` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='消息通知表'
    "
];

foreach ($tables as $tableName => $sql) {
    try {
        $conn->exec($sql);
        echo "✓ 表 {$tableName} 创建成功\n";
    } catch(PDOException $e) {
        echo "✗ 表 {$tableName} 创建失败: " . $e->getMessage() . "\n";
        exit(1);
    }
}
echo "\n";

// 步骤5: 插入初始数据
echo "[步骤 5/5] 插入初始数据...\n";

// 生成密码哈希
$readerPasswordHash = password_hash('lzmnb', PASSWORD_DEFAULT);
$adminPasswordHash = password_hash('adminnb666', PASSWORD_DEFAULT);

try {
    // 插入读者账号
    $stmt = $conn->prepare("INSERT INTO `readers` (`username`, `password`, `real_name`, `phone`, `max_borrow`, `status`) VALUES (:username, :password, :real_name, :phone, :max_borrow, :status)");
    $stmt->execute([
        'username' => 'reader',
        'password' => $readerPasswordHash,
        'real_name' => '测试读者',
        'phone' => '13800138000',
        'max_borrow' => 5,
        'status' => 1
    ]);
    echo "✓ 读者账号创建成功 (reader/lzmnb)\n";
    
    // 插入管理员账号
    $stmt = $conn->prepare("INSERT INTO `admins` (`username`, `password`, `real_name`, `status`) VALUES (:username, :password, :real_name, :status)");
    $stmt->execute([
        'username' => 'admin',
        'password' => $adminPasswordHash,
        'real_name' => '系统管理员',
        'status' => 1
    ]);
    echo "✓ 管理员账号创建成功 (admin/adminnb666)\n";
    
    // 插入示例图书
    $books = [
        ['9787115428028', 'PHP从入门到精通', '张三', '编程开发', 'A区-1楼-01书架', 5, 3, 2020, '人民邮电出版社', 'PHP编程语言入门与进阶教程'],
        ['9787115419446', 'MySQL数据库从入门到精通', '李四', '数据库', 'A区-1楼-02书架', 3, 2, 2019, '人民邮电出版社', 'MySQL数据库管理与优化指南'],
        ['9787115438768', 'JavaScript高级程序设计', '王五', '编程开发', 'A区-1楼-03书架', 4, 4, 2021, '人民邮电出版社', 'JavaScript核心技术与最佳实践'],
        ['9787115456789', 'Python编程：从入门到实践', '赵六', '编程开发', 'A区-1楼-04书架', 6, 5, 2022, '人民邮电出版社', 'Python全栈开发实战教程'],
        ['9787115478901', '数据结构与算法分析', '孙七', '计算机科学', 'B区-2楼-01书架', 3, 3, 2018, '清华大学出版社', '经典数据结构与算法详解'],
        ['9787115490123', '计算机网络：自顶向下方法', '周八', '计算机网络', 'B区-2楼-02书架', 4, 4, 2019, '机械工业出版社', '计算机网络原理与应用'],
        ['9787115501234', '操作系统导论', '吴九', '计算机科学', 'B区-2楼-03书架', 3, 2, 2020, '清华大学出版社', '操作系统核心概念与实践'],
        ['9787115512345', '深入理解计算机系统', '郑十', '计算机科学', 'B区-2楼-04书架', 5, 4, 2017, '机械工业出版社', '计算机系统底层原理详解'],
        ['9787115523456', '设计模式：可复用面向对象软件的基础', '钱十一', '软件工程', 'C区-3楼-01书架', 2, 2, 2016, '机械工业出版社', '经典设计模式详解'],
        ['9787115534567', '代码整洁之道', '陈十二', '软件工程', 'C区-3楼-02书架', 4, 3, 2018, '人民邮电出版社', '编写高质量代码的实践指南']
    ];
    
    $stmt = $conn->prepare("INSERT INTO `books` (`isbn`, `title`, `author`, `category`, `location`, `total`, `available`, `publish_year`, `publisher`, `description`, `status`) VALUES (:isbn, :title, :author, :category, :location, :total, :available, :publish_year, :publisher, :description, :status)");
    
    foreach ($books as $book) {
        $stmt->execute([
            'isbn' => $book[0],
            'title' => $book[1],
            'author' => $book[2],
            'category' => $book[3],
            'location' => $book[4],
            'total' => $book[5],
            'available' => $book[6],
            'publish_year' => $book[7],
            'publisher' => $book[8],
            'description' => $book[9],
            'status' => 1
        ]);
    }
    echo "✓ 示例图书数据插入成功 (10本)\n";
    
} catch(PDOException $e) {
    echo "✗ 初始数据插入失败: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n========================================\n";
echo "✓ 数据库安装完成！\n";
echo "========================================\n\n";

echo "数据库信息:\n";
echo "- 数据库名: {$dbname}\n";
echo "- 字符集: utf8mb4\n";
echo "- 排序规则: utf8mb4_unicode_ci\n\n";

echo "测试账号:\n";
echo "- 读者账号: reader / lzmnb\n";
echo "- 管理员账号: admin / adminnb666\n\n";

echo "下一步:\n";
echo "1. 访问 login.php 测试登录功能\n";
echo "2. 查看 DATABASE_README.md 了解详细文档\n";
echo "3. 根据需要修改 db_config.php 中的数据库配置\n\n";

echo "========================================\n";
?>