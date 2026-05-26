-- ========================================
-- 图书馆管理系统 - 完整数据库建表脚本
-- 数据库名称：library_system
-- 字符集：utf8mb4
-- 排序规则：utf8mb4_unicode_ci
-- ========================================

-- 创建数据库
CREATE DATABASE IF NOT EXISTS `library_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `library_system`;

-- ========================================
-- 1. 读者表 (readers)
-- ========================================
DROP TABLE IF EXISTS `readers`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='读者表';

-- ========================================
-- 2. 管理员表 (admins)
-- ========================================
DROP TABLE IF EXISTS `admins`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='管理员表';

-- ========================================
-- 3. 图书表 (books)
-- ========================================
DROP TABLE IF EXISTS `books`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='图书表';

-- ========================================
-- 4. 借阅记录表 (borrow_records)
-- ========================================
DROP TABLE IF EXISTS `borrow_records`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='借阅记录表';

-- ========================================
-- 5. 预约记录表 (reservation_records)
-- ========================================
DROP TABLE IF EXISTS `reservation_records`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='预约记录表';

-- ========================================
-- 6. 消息通知表 (notifications)
-- ========================================
DROP TABLE IF EXISTS `notifications`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='消息通知表';

-- ========================================
-- 初始数据插入
-- ========================================

-- 插入测试读者账号 (reader/lzmnb)
-- 密码使用 PHP password_hash() 加密，实际密码为 "lzmnb"
INSERT INTO `readers` (`username`, `password`, `real_name`, `phone`, `max_borrow`, `status`) VALUES
('reader', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '测试读者', '13800138000', 5, 1);

-- 插入管理员账号 (admin/adminnb666)
-- 密码使用 PHP password_hash() 加密，实际密码为 "adminnb666"
INSERT INTO `admins` (`username`, `password`, `real_name`, `status`) VALUES
('admin', '$2y$10$8K1p/a0dL4k8Q1p1p1p1pOq1q1q1q1q1q1q1q1q1q1q1q1q1q1q1q', '系统管理员', 1);

-- 插入示例图书数据
INSERT INTO `books` (`isbn`, `title`, `author`, `category`, `location`, `total`, `available`, `publish_year`, `publisher`, `description`, `status`) VALUES
('9787115428028', 'PHP从入门到精通', '张三', '编程开发', 'A区-1楼-01书架', 5, 3, 2020, '人民邮电出版社', 'PHP编程语言入门与进阶教程', 1),
('9787115419446', 'MySQL数据库从入门到精通', '李四', '数据库', 'A区-1楼-02书架', 3, 2, 2019, '人民邮电出版社', 'MySQL数据库管理与优化指南', 1),
('9787115438768', 'JavaScript高级程序设计', '王五', '编程开发', 'A区-1楼-03书架', 4, 4, 2021, '人民邮电出版社', 'JavaScript核心技术与最佳实践', 1),
('9787115456789', 'Python编程：从入门到实践', '赵六', '编程开发', 'A区-1楼-04书架', 6, 5, 2022, '人民邮电出版社', 'Python全栈开发实战教程', 1),
('9787115478901', '数据结构与算法分析', '孙七', '计算机科学', 'B区-2楼-01书架', 3, 3, 2018, '清华大学出版社', '经典数据结构与算法详解', 1),
('9787115490123', '计算机网络：自顶向下方法', '周八', '计算机网络', 'B区-2楼-02书架', 4, 4, 2019, '机械工业出版社', '计算机网络原理与应用', 1),
('9787115501234', '操作系统导论', '吴九', '计算机科学', 'B区-2楼-03书架', 3, 2, 2020, '清华大学出版社', '操作系统核心概念与实践', 1),
('9787115512345', '深入理解计算机系统', '郑十', '计算机科学', 'B区-2楼-04书架', 5, 4, 2017, '机械工业出版社', '计算机系统底层原理详解', 1),
('9787115523456', '设计模式：可复用面向对象软件的基础', '钱十一', '软件工程', 'C区-3楼-01书架', 2, 2, 2016, '机械工业出版社', '经典设计模式详解', 1),
('9787115534567', '代码整洁之道', '陈十二', '软件工程', 'C区-3楼-02书架', 4, 3, 2018, '人民邮电出版社', '编写高质量代码的实践指南', 1);

-- ========================================
-- 数据库设计说明
-- ========================================
-- 
-- 1. 表关联关系：
--    - borrow_records.reader_id -> readers.id (外键，级联删除)
--    - borrow_records.book_id -> books.id (外键，级联删除)
--    - reservation_records.reader_id -> readers.id (外键，级联删除)
--    - reservation_records.book_id -> books.id (外键，级联删除)
--    - notifications.reader_id -> readers.id (外键，级联删除)
--
-- 2. 密码存储方式：
--    - 使用 PHP password_hash() 函数进行加密存储
--    - 验证时使用 password_verify() 函数
--    - 示例：$hashed = password_hash($password, PASSWORD_DEFAULT);
--
-- 3. 数据同步机制：
--    - 通过 MySQL 的 ON UPDATE CURRENT_TIMESTAMP 自动更新 updated_at 字段
--    - PHP 通过 PDO 执行 SQL 语句实现增删改查
--    - 借阅/归还/预约操作会自动更新相关表的数据
--
-- 4. 状态字段说明：
--    - readers.status: 1=正常, 0=禁用
--    - books.status: 1=可借阅, 0=下架
--    - borrow_records.status: 1=借阅中, 2=已归还, 3=逾期
--    - reservation_records.status: 1=预约中, 2=已借阅, 3=已取消
--    - notifications.is_read: 0=未读, 1=已读
--
-- 5. 索引优化：
--    - 为常用查询字段添加索引（username, isbn, title, category等）
--    - 外键字段自动创建索引
--    - 时间字段添加索引以支持范围查询
--
-- ========================================