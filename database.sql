-- ========================================
-- 图书馆管理系统 - 数据库导出
-- 数据库名: library_system
-- 导出时间: 2026-05-27 09:52:03
-- ========================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `library_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `library_system`;

-- ========================================
-- 表结构: admins
-- ========================================
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '管理员ID，主键',
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '账号',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '密码（加密存储）',
  `real_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '真实姓名',
  `status` tinyint(4) DEFAULT '1' COMMENT '账号状态（1正常/0禁用）',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='管理员表';

-- ========================================
-- 表数据: admins (1 条记录)
-- ========================================
INSERT INTO `admins` (`id`, `username`, `password`, `real_name`, `status`, `created_at`, `updated_at`) VALUES
('1', 'admin', '$2y$10$giaJvJfnictBxve.jMAv8ub1/GpyRAEDwHTPyGIETpuPyOM2JX9LK', '系统管理员', '1', '2026-05-27 08:55:47', '2026-05-27 08:55:47');

-- ========================================
-- 表结构: books
-- ========================================
DROP TABLE IF EXISTS `books`;
CREATE TABLE `books` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '图书ID，主键',
  `isbn` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'ISBN号',
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '书名',
  `author` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '作者',
  `category` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '分类',
  `location` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '馆藏位置',
  `total` int(11) NOT NULL DEFAULT '0' COMMENT '馆藏总数',
  `available` int(11) NOT NULL DEFAULT '0' COMMENT '可借阅数量',
  `borrow_count` int(11) NOT NULL DEFAULT '0' COMMENT '借阅次数',
  `publish_year` int(11) DEFAULT NULL COMMENT '出版年份',
  `publisher` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '出版社',
  `description` text COLLATE utf8mb4_unicode_ci COMMENT '图书简介',
  `cover_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '封面图片路径',
  `status` tinyint(4) DEFAULT '1' COMMENT '图书状态（1可借阅/0下架）',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '录入时间',
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_isbn` (`isbn`),
  KEY `idx_title` (`title`),
  KEY `idx_author` (`author`),
  KEY `idx_category` (`category`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='图书表';

-- ========================================
-- 表数据: books (72 条记录)
-- ========================================
INSERT INTO `books` (`id`, `isbn`, `title`, `author`, `category`, `location`, `total`, `available`, `borrow_count`, `publish_year`, `publisher`, `description`, `cover_image`, `status`, `created_at`, `updated_at`) VALUES
('1', '9787115428028', 'PHP从入门到精通', '张三', '编程开发', 'A区-1楼-01书架', '5', '3', '0', '2020', '人民邮电出版社', 'PHP编程语言入门与进阶教程', NULL, '1', '2026-05-27 09:17:29', '2026-05-27 09:17:29'),
('2', '9787115419446', 'MySQL数据库从入门到精通', '李四', '数据库', 'A区-1楼-02书架', '3', '2', '0', '2019', '人民邮电出版社', 'MySQL数据库管理与优化指南', NULL, '1', '2026-05-27 09:17:29', '2026-05-27 09:17:29'),
('3', '9787115438768', 'JavaScript高级程序设计', '王五', '编程开发', 'A区-1楼-03书架', '4', '4', '0', '2021', '人民邮电出版社', 'JavaScript核心技术与最佳实践', NULL, '1', '2026-05-27 09:17:29', '2026-05-27 09:17:29'),
('4', '9787115456789', 'Python编程：从入门到实践', '赵六', '编程开发', 'A区-1楼-04书架', '6', '5', '0', '2022', '人民邮电出版社', 'Python全栈开发实战教程', NULL, '1', '2026-05-27 09:17:29', '2026-05-27 09:17:29'),
('5', '9787115478901', '数据结构与算法分析', '孙七', '计算机科学', 'B区-2楼-01书架', '3', '3', '0', '2018', '清华大学出版社', '经典数据结构与算法详解', NULL, '1', '2026-05-27 09:17:29', '2026-05-27 09:17:29'),
('6', '9787115490123', '计算机网络：自顶向下方法', '周八', '计算机网络', 'B区-2楼-02书架', '4', '4', '0', '2019', '机械工业出版社', '计算机网络原理与应用', NULL, '1', '2026-05-27 09:17:29', '2026-05-27 09:17:29'),
('7', '9787115501234', '操作系统导论', '吴九', '计算机科学', 'B区-2楼-03书架', '3', '2', '0', '2020', '清华大学出版社', '操作系统核心概念与实践', NULL, '1', '2026-05-27 09:17:29', '2026-05-27 09:17:29'),
('8', '9787115512345', '深入理解计算机系统', '郑十', '计算机科学', 'B区-3楼-08书架', '4', '3', '0', '2019', '机械工业出版社', '计算机系统原理', NULL, '1', '2026-05-27 09:17:29', '2026-05-27 09:17:29'),
('9', '9787115523456', '设计模式：可复用面向对象软件的基础', '钱十一', '软件工程', 'C区-3楼-01书架', '2', '2', '0', '2016', '机械工业出版社', '经典设计模式详解', NULL, '1', '2026-05-27 09:17:29', '2026-05-27 09:17:29'),
('10', '9787115534567', '代码整洁之道', '陈十二', '软件工程', 'C区-3楼-02书架', '4', '3', '0', '2018', '人民邮电出版社', '编写高质量代码的实践指南', NULL, '1', '2026-05-27 09:17:29', '2026-05-27 09:17:29'),
('11', '9787111213826', 'Java编程思想', 'Bruce Eckel', '编程开发', 'A区-1楼-05书架', '3', '3', '0', '2019', '机械工业出版社', 'Java编程经典著作', NULL, '1', '2026-05-27 09:17:29', '2026-05-27 09:17:29'),
('12', '9787111547893', '深入理解Java虚拟机', '周志明', '编程开发', 'A区-1楼-06书架', '4', '3', '0', '2020', '机械工业出版社', 'JVM原理与性能优化', NULL, '1', '2026-05-27 09:17:29', '2026-05-27 09:17:29'),
('13', '9787111255833', 'Effective Java', 'Joshua Bloch', '编程开发', 'A区-1楼-07书架', '2', '2', '0', '2018', '机械工业出版社', 'Java最佳实践', NULL, '1', '2026-05-27 09:17:29', '2026-05-27 09:17:29'),
('14', '9787115342812', 'C++ Primer', 'Stanley B. Lippman', '编程开发', 'A区-1楼-08书架', '3', '2', '0', '2019', '人民邮电出版社', 'C++经典教程', NULL, '1', '2026-05-27 09:17:29', '2026-05-27 09:17:29'),
('15', '9787111534618', 'Go语言圣经', 'Alan A.A. Donovan', '编程开发', 'A区-1楼-09书架', '2', '1', '0', '2021', '机械工业出版社', 'Go语言实战指南', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('16', '9787115469852', 'Kotlin实战', 'Dmitry Jemerov', '编程开发', 'A区-1楼-10书架', '2', '2', '0', '2020', '人民邮电出版社', 'Kotlin开发入门', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('17', '9787115507089', 'TypeScript编程', 'Boris Cherny', '编程开发', 'A区-1楼-11书架', '3', '3', '0', '2021', '人民邮电出版社', 'TypeScript核心技术', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('18', '9787115336781', 'Node.js实战', 'Mike Cantelon', '编程开发', 'A区-1楼-12书架', '3', '2', '0', '2019', '人民邮电出版社', 'Node.js开发实战', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('19', '9787115431837', 'Spring Boot实战', 'Craig Walls', '编程开发', 'A区-1楼-13书架', '4', '4', '0', '2020', '人民邮电出版社', 'Spring Boot快速开发', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('20', '9787302482132', 'Vue.js实战', '梁灏', '编程开发', 'A区-1楼-14书架', '3', '3', '0', '2019', '清华大学出版社', 'Vue.js前端实战', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('21', '9787115508130', 'React实战', 'Mark Tiede', '编程开发', 'A区-1楼-15书架', '2', '2', '0', '2020', '人民邮电出版社', 'React前端开发', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('22', '9787111575726', 'Flutter实战', '亢少军', '编程开发', 'A区-1楼-16书架', '2', '1', '0', '2021', '机械工业出版社', 'Flutter跨平台开发', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('23', '9787115486343', 'Dart程序设计', 'Kathy Walrath', '编程开发', 'A区-1楼-17书架', '2', '2', '0', '2020', '人民邮电出版社', 'Dart语言基础', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('24', '9787115514361', 'Rust程序设计', 'Steve Klabnik', '编程开发', 'A区-1楼-18书架', '2', '1', '0', '2021', '人民邮电出版社', 'Rust系统编程', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('25', '9787302473254', 'C#高级编程', 'Christian Nagel', '编程开发', 'A区-1楼-19书架', '3', '1', '2', '2019', '清华大学出版社', 'C#和.NET编程', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:41:06'),
('26', '9787115353242', 'Ruby元编程', 'Paolo Perrotta', '编程开发', 'A区-1楼-20书架', '2', '2', '0', '2019', '人民邮电出版社', 'Ruby高级编程', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('27', '9787111312500', 'MySQL技术内幕', '姜承尧', '数据库', 'A区-2楼-01书架', '3', '3', '0', '2018', '机械工业出版社', 'MySQL原理与实践', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('28', '9787115350692', '高性能MySQL', 'Baron Schwartz', '数据库', 'A区-2楼-02书架', '4', '3', '0', '2020', '人民邮电出版社', 'MySQL性能优化', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('29', '9787115459782', '深入浅出MySQL', '姜承尧', '数据库', 'A区-2楼-03书架', '3', '2', '0', '2020', '人民邮电出版社', 'MySQL开发实践', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('30', '9787115475856', 'Redis设计与实现', '黄健宏', '数据库', 'A区-2楼-04书架', '3', '3', '0', '2019', '人民邮电出版社', 'Redis核心原理', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('31', '9787115500466', 'MongoDB权威指南', 'Kristina Chodorow', '数据库', 'A区-2楼-05书架', '2', '1', '0', '2021', '人民邮电出版社', 'MongoDB入门到精通', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('32', '9787115487418', 'PostgreSQL实战', '冯若航', '数据库', 'A区-2楼-06书架', '2', '2', '0', '2020', '人民邮电出版社', 'PostgreSQL数据库开发', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('33', '9787302482170', 'Oracle数据库编程', 'Steve Feuerstein', '数据库', 'A区-2楼-07书架', '2', '2', '0', '2019', '清华大学出版社', 'Oracle数据库开发', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('34', '9787115477126', 'SQL必知必会', 'Alan Beaulieu', '数据库', 'A区-2楼-08书架', '4', '4', '0', '2020', '人民邮电出版社', 'SQL基础教程', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('35', '9787111400851', '数据库系统概念', 'Abraham Silberschatz', '数据库', 'A区-2楼-09书架', '2', '1', '0', '2019', '机械工业出版社', '数据库原理经典', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('36', '9787111075547', '算法导论', 'Thomas H. Cormen', '算法', 'B区-2楼-04书架', '4', '4', '0', '2019', '机械工业出版社', '算法理论经典', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('37', '9787115336422', '编程珠玑', 'Jon Bentley', '算法', 'B区-2楼-05书架', '3', '2', '0', '2019', '人民邮电出版社', '编程技巧精选', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('38', '9787121296171', '剑指Offer', '何海涛', '算法', 'B区-2楼-06书架', '5', '4', '0', '2021', '电子工业出版社', '面试算法题解析', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('39', '9787302241478', '算法竞赛入门经典', '刘汝佳', '算法', 'B区-2楼-07书架', '3', '3', '0', '2018', '清华大学出版社', '算法竞赛入门', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('40', '9787302463770', '数据结构与算法', '邓俊辉', '算法', 'B区-2楼-08书架', '3', '2', '0', '2020', '清华大学出版社', '数据结构基础', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('41', '9787115473661', '图解算法', 'Aditya Bhargava', '算法', 'B区-2楼-09书架', '4', '3', '0', '2020', '人民邮电出版社', '算法可视化学习', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('42', '9787302110992', '计算机程序设计艺术', 'Donald E. Knuth', '算法', 'B区-2楼-10书架', '2', '1', '0', '2019', '清华大学出版社', '算法圣经', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('43', '9787121051309', '算法设计与分析', '王晓东', '算法', 'B区-3楼-11书架', '2', '2', '0', '2017', '电子工业出版社', '算法设计方法', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('44', '9787111526071', '数据结构与算法Java描述', 'Mark Allen Weiss', '算法', 'B区-3楼-12书架', '2', '2', '0', '2018', '机械工业出版社', '数据结构Java实现', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('45', '9787111298463', 'TCP/IP详解卷1', 'W. Richard Stevens', '计算机网络', 'B区-3楼-01书架', '3', '2', '0', '2018', '机械工业出版社', 'TCP/IP协议详解', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('46', '9787121298738', '深入理解计算机网络', '谢希仁', '计算机网络', 'B区-3楼-02书架', '4', '4', '0', '2019', '电子工业出版社', '计算机网络基础', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('47', '9787115433756', '网络是怎样连接的', '户根勤', '计算机网络', 'B区-3楼-03书架', '3', '3', '0', '2020', '人民邮电出版社', '网络原理图解', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('48', '9787115281487', 'HTTP权威指南', 'David Gourley', '计算机网络', 'B区-3楼-04书架', '3', '2', '0', '2020', '人民邮电出版社', 'HTTP协议详解', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('49', '9787115353747', '图解HTTP', '上野宣', '计算机网络', 'B区-3楼-05书架', '4', '4', '0', '2021', '人民邮电出版社', 'HTTP协议图解', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('50', '9787115341761', 'Web性能权威指南', 'Ilya Grigorik', '计算机网络', 'B区-3楼-06书架', '2', '1', '0', '2020', '人民邮电出版社', 'Web性能优化', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('51', '9787121333669', '深入浅出HTTPS', '余锋', '计算机网络', 'B区-3楼-07书架', '2', '2', '0', '2019', '电子工业出版社', 'HTTPS安全协议', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('52', '9787111255444', '现代操作系统', 'Andrew S. Tanenbaum', '计算机科学', 'B区-3楼-09书架', '3', '3', '0', '2019', '机械工业出版社', '操作系统经典', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('53', '9787121293764', '操作系统：精髓与设计原理', 'William Stallings', '计算机科学', 'B区-3楼-10书架', '2', '1', '0', '2020', '电子工业出版社', '操作系统原理', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('54', '9787115348098', '鸟哥的Linux私房菜', '鸟哥', '计算机科学', 'B区-4楼-01书架', '5', '4', '0', '2020', '人民邮电出版社', 'Linux入门经典', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('55', '9787115308627', 'Linux内核设计与实现', 'Robert Love', '计算机科学', 'B区-4楼-02书架', '2', '1', '0', '2019', '人民邮电出版社', 'Linux内核原理', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('56', '9787111373644', '操作系统概念', 'Abraham Silberschatz', '计算机科学', 'B区-4楼-03书架', '2', '1', '0', '2018', '机械工业出版社', '操作系统概念', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('57', '9787115515658', 'UNIX环境高级编程', 'W. Richard Stevens', '计算机科学', 'B区-4楼-04书架', '2', '1', '0', '2021', '人民邮电出版社', 'UNIX编程经典', NULL, '1', '2026-05-27 09:17:30', '2026-05-27 09:17:30'),
('58', '9787115298885', '重构：改善既有代码的设计', 'Martin Fowler', '软件工程', 'C区-3楼-03书架', '3', '2', '0', '2019', '人民邮电出版社', '代码重构技术', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31'),
('59', '9787121158345', '代码大全', 'Steve McConnell', '软件工程', 'C区-3楼-04书架', '2', '1', '0', '2018', '电子工业出版社', '软件开发实用指南', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31'),
('60', '9787302071976', '敏捷软件开发', 'Robert C. Martin', '软件工程', 'C区-3楼-05书架', '3', '2', '0', '2018', '清华大学出版社', '敏捷开发实践', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31'),
('61', '9787302155478', '人月神话', 'Frederick P. Brooks', '软件工程', 'C区-3楼-06书架', '2', '1', '0', '2018', '清华大学出版社', '软件工程经典', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31'),
('62', '9787508353943', '深入理解Linux内核', 'Daniel P. Bovet', '操作系统', 'B区-4楼-05书架', '2', '1', '0', '2018', '中国电力出版社', 'Linux内核深度解析', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31'),
('63', '9787111358671', 'Git权威指南', '蒋鑫', '版本控制', 'C区-4楼-01书架', '3', '3', '0', '2020', '机械工业出版社', 'Git版本控制', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31'),
('64', '9787111561514', 'Docker技术入门与实践', '杨保华', '云计算', 'C区-4楼-02书架', '4', '3', '0', '2020', '机械工业出版社', 'Docker容器技术', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31'),
('65', '9787121318795', 'Kubernetes权威指南', '闫健勇', '云计算', 'C区-4楼-03书架', '3', '2', '0', '2019', '电子工业出版社', 'K8s集群管理', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31'),
('66', '9787115461476', '深度学习', 'Ian Goodfellow', '人工智能', 'C区-5楼-01书架', '2', '1', '0', '2020', '人民邮电出版社', '深度学习经典教材', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31'),
('67', '9787302455451', '机器学习', '周志华', '人工智能', 'C区-5楼-02书架', '4', '4', '0', '2021', '清华大学出版社', '机器学习入门教材', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31'),
('68', '9787302275955', '统计学习方法', '李航', '人工智能', 'C区-5楼-03书架', '3', '2', '0', '2019', '清华大学出版社', '统计学习方法', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31'),
('69', '9787302230724', '计算机视觉', 'Richard Szeliski', '人工智能', 'C区-5楼-04书架', '2', '1', '0', '2019', '清华大学出版社', '计算机视觉基础', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31'),
('70', '9787115485298', '自然语言处理实战', 'Hobson Lane', '人工智能', 'C区-5楼-05书架', '2', '2', '0', '2020', '人民邮电出版社', 'NLP实战', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31'),
('71', '9787115249490', '黑客与画家', 'Paul Graham', '人文', 'C区-6楼-01书架', '3', '3', '0', '2021', '人民邮电出版社', '程序员必读', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31'),
('72', '9787115226927', '代码整洁之道：程序员的职业素养', 'Robert C. Martin', '软件工程', 'C区-6楼-02书架', '3', '2', '0', '2020', '人民邮电出版社', '程序员职业素养培养', NULL, '1', '2026-05-27 09:17:31', '2026-05-27 09:17:31');

-- ========================================
-- 表结构: borrow_records
-- ========================================
DROP TABLE IF EXISTS `borrow_records`;
CREATE TABLE `borrow_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '借阅记录ID，主键',
  `reader_id` int(11) NOT NULL COMMENT '读者ID',
  `book_id` int(11) NOT NULL COMMENT '图书ID',
  `borrow_date` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '借阅日期',
  `due_date` datetime NOT NULL COMMENT '应还日期',
  `return_date` datetime DEFAULT NULL COMMENT '归还日期',
  `status` tinyint(4) DEFAULT '1' COMMENT '状态（1借阅中/2已归还/3逾期）',
  `renew_count` int(11) NOT NULL DEFAULT '0' COMMENT '续借次数',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '记录创建时间',
  PRIMARY KEY (`id`),
  KEY `idx_reader_id` (`reader_id`),
  KEY `idx_book_id` (`book_id`),
  KEY `idx_status` (`status`),
  KEY `idx_borrow_date` (`borrow_date`),
  KEY `idx_due_date` (`due_date`),
  CONSTRAINT `fk_borrow_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_borrow_reader` FOREIGN KEY (`reader_id`) REFERENCES `readers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='借阅记录表';

-- ========================================
-- 表数据: borrow_records (2 条记录)
-- ========================================
INSERT INTO `borrow_records` (`id`, `reader_id`, `book_id`, `borrow_date`, `due_date`, `return_date`, `status`, `renew_count`, `created_at`) VALUES
('6', '2', '25', '2026-05-27 09:38:41', '2026-06-26 09:38:41', '2026-05-27 09:38:51', '2', '0', '2026-05-27 09:38:41'),
('7', '2', '25', '2026-05-27 09:41:06', '2026-06-26 09:41:06', NULL, '1', '0', '2026-05-27 09:41:06');

-- ========================================
-- 表结构: notifications
-- ========================================
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '通知ID，主键',
  `reader_id` int(11) NOT NULL COMMENT '读者ID',
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '通知类型（borrow/return/overdue/reserve）',
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '通知标题',
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '通知内容',
  `is_read` tinyint(4) DEFAULT '0' COMMENT '是否已读（0未读/1已读）',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `idx_reader_id` (`reader_id`),
  KEY `idx_is_read` (`is_read`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `fk_notification_reader` FOREIGN KEY (`reader_id`) REFERENCES `readers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='消息通知表';

-- ========================================
-- 表结构: readers
-- ========================================
DROP TABLE IF EXISTS `readers`;
CREATE TABLE `readers` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '读者ID，主键',
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '账号',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '密码（加密存储）',
  `real_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '真实姓名',
  `phone` varchar(11) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '手机号',
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '邮箱',
  `max_borrow` int(11) DEFAULT '5' COMMENT '最大可借数量',
  `status` tinyint(4) DEFAULT '1' COMMENT '账号状态（1正常/0禁用）',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '注册时间',
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '信息更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_username` (`username`),
  KEY `idx_phone` (`phone`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='读者表';

-- ========================================
-- 表数据: readers (2 条记录)
-- ========================================
INSERT INTO `readers` (`id`, `username`, `password`, `real_name`, `phone`, `email`, `max_borrow`, `status`, `created_at`, `updated_at`) VALUES
('1', 'reader', '$2y$10$Wj.OjZ2uKdGZsFmIc5XT5./QEft1WXo4lrTKSlnMDBSvWYfrlLV0S', '测试读者', '13800138000', NULL, '5', '1', '2026-05-27 08:55:47', '2026-05-27 08:55:47'),
('2', 'abb2335', '$2y$10$lSDoKLIjuoWQwct7wE1gx.anWhiu/bhnyx3UYSMc5cRAMHG8D8NEK', 'abb2335', '18038740212', NULL, '5', '1', '2026-05-27 09:14:02', '2026-05-27 09:14:02');

-- ========================================
-- 表结构: reservation_records
-- ========================================
DROP TABLE IF EXISTS `reservation_records`;
CREATE TABLE `reservation_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '预约记录ID，主键',
  `reader_id` int(11) NOT NULL COMMENT '读者ID',
  `book_id` int(11) NOT NULL COMMENT '图书ID',
  `reserve_date` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '预约日期',
  `status` tinyint(4) DEFAULT '1' COMMENT '状态（1预约中/2已借阅/3已取消）',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '记录创建时间',
  PRIMARY KEY (`id`),
  KEY `idx_reader_id` (`reader_id`),
  KEY `idx_book_id` (`book_id`),
  KEY `idx_status` (`status`),
  KEY `idx_reserve_date` (`reserve_date`),
  CONSTRAINT `fk_reserve_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reserve_reader` FOREIGN KEY (`reader_id`) REFERENCES `readers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='预约记录表';

COMMIT;
