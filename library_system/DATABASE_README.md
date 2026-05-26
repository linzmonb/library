# 图书馆管理系统 - 数据库设计文档

## 一、数据库基础信息

- **数据库名称**: `library_system`
- **字符集**: `utf8mb4`
- **排序规则**: `utf8mb4_unicode_ci`
- **存储引擎**: InnoDB

## 二、数据表结构

### 1. 读者表 (readers)

| 字段名 | 类型 | 说明 | 约束 |
|--------|------|------|------|
| id | INT | 读者ID，主键 | AUTO_INCREMENT, PRIMARY KEY |
| username | VARCHAR(50) | 账号 | UNIQUE, NOT NULL |
| password | VARCHAR(255) | 密码（加密存储） | NOT NULL |
| real_name | VARCHAR(50) | 真实姓名 | NULL |
| phone | VARCHAR(11) | 手机号 | NULL, INDEX |
| max_borrow | INT | 最大可借数量 | DEFAULT 5 |
| status | TINYINT | 账号状态 | DEFAULT 1 (1正常/0禁用) |
| created_at | DATETIME | 注册时间 | DEFAULT CURRENT_TIMESTAMP |
| updated_at | DATETIME | 信息更新时间 | ON UPDATE CURRENT_TIMESTAMP |

### 2. 管理员表 (admins)

| 字段名 | 类型 | 说明 | 约束 |
|--------|------|------|------|
| id | INT | 管理员ID，主键 | AUTO_INCREMENT, PRIMARY KEY |
| username | VARCHAR(50) | 账号 | UNIQUE, NOT NULL |
| password | VARCHAR(255) | 密码（加密存储） | NOT NULL |
| real_name | VARCHAR(50) | 真实姓名 | NULL |
| status | TINYINT | 账号状态 | DEFAULT 1 (1正常/0禁用) |
| created_at | DATETIME | 创建时间 | DEFAULT CURRENT_TIMESTAMP |
| updated_at | DATETIME | 更新时间 | ON UPDATE CURRENT_TIMESTAMP |

### 3. 图书表 (books)

| 字段名 | 类型 | 说明 | 约束 |
|--------|------|------|------|
| id | INT | 图书ID，主键 | AUTO_INCREMENT, PRIMARY KEY |
| isbn | VARCHAR(20) | ISBN号 | UNIQUE, NOT NULL |
| title | VARCHAR(100) | 书名 | NOT NULL, INDEX |
| author | VARCHAR(50) | 作者 | NOT NULL, INDEX |
| category | VARCHAR(30) | 分类 | NOT NULL, INDEX |
| location | VARCHAR(50) | 馆藏位置 | NOT NULL |
| total | INT | 馆藏总数 | NOT NULL, DEFAULT 0 |
| available | INT | 可借阅数量 | NOT NULL, DEFAULT 0 |
| publish_year | INT | 出版年份 | NULL |
| publisher | VARCHAR(100) | 出版社 | NULL |
| description | TEXT | 图书简介 | NULL |
| cover_image | VARCHAR(255) | 封面图片路径 | NULL |
| status | TINYINT | 图书状态 | DEFAULT 1 (1可借阅/0下架) |
| created_at | DATETIME | 录入时间 | DEFAULT CURRENT_TIMESTAMP |
| updated_at | DATETIME | 更新时间 | ON UPDATE CURRENT_TIMESTAMP |

### 4. 借阅记录表 (borrow_records)

| 字段名 | 类型 | 说明 | 约束 |
|--------|------|------|------|
| id | INT | 借阅记录ID，主键 | AUTO_INCREMENT, PRIMARY KEY |
| reader_id | INT | 读者ID | NOT NULL, FOREIGN KEY -> readers.id |
| book_id | INT | 图书ID | NOT NULL, FOREIGN KEY -> books.id |
| borrow_date | DATETIME | 借阅日期 | DEFAULT CURRENT_TIMESTAMP, INDEX |
| due_date | DATETIME | 应还日期 | NOT NULL, INDEX |
| return_date | DATETIME | 归还日期 | NULL |
| status | TINYINT | 状态 | DEFAULT 1 (1借阅中/2已归还/3逾期), INDEX |
| created_at | DATETIME | 记录创建时间 | DEFAULT CURRENT_TIMESTAMP |

### 5. 预约记录表 (reservation_records)

| 字段名 | 类型 | 说明 | 约束 |
|--------|------|------|------|
| id | INT | 预约记录ID，主键 | AUTO_INCREMENT, PRIMARY KEY |
| reader_id | INT | 读者ID | NOT NULL, FOREIGN KEY -> readers.id |
| book_id | INT | 图书ID | NOT NULL, FOREIGN KEY -> books.id |
| reserve_date | DATETIME | 预约日期 | DEFAULT CURRENT_TIMESTAMP, INDEX |
| status | TINYINT | 状态 | DEFAULT 1 (1预约中/2已借阅/3已取消), INDEX |
| created_at | DATETIME | 记录创建时间 | DEFAULT CURRENT_TIMESTAMP |

### 6. 消息通知表 (notifications)

| 字段名 | 类型 | 说明 | 约束 |
|--------|------|------|------|
| id | INT | 通知ID，主键 | AUTO_INCREMENT, PRIMARY KEY |
| reader_id | INT | 读者ID | NOT NULL, FOREIGN KEY -> readers.id |
| type | VARCHAR(20) | 通知类型 | NOT NULL (borrow/return/overdue/reserve) |
| title | VARCHAR(100) | 通知标题 | NOT NULL |
| content | TEXT | 通知内容 | NOT NULL |
| is_read | TINYINT | 是否已读 | DEFAULT 0 (0未读/1已读), INDEX |
| created_at | DATETIME | 创建时间 | DEFAULT CURRENT_TIMESTAMP, INDEX |

## 三、表关联关系

```
readers (读者表)
    ├── borrow_records (借阅记录) [reader_id -> readers.id, ON DELETE CASCADE]
    ├── reservation_records (预约记录) [reader_id -> readers.id, ON DELETE CASCADE]
    └── notifications (消息通知) [reader_id -> readers.id, ON DELETE CASCADE]

books (图书表)
    ├── borrow_records (借阅记录) [book_id -> books.id, ON DELETE CASCADE]
    └── reservation_records (预约记录) [book_id -> books.id, ON DELETE CASCADE]
```

## 四、密码存储方式

使用 PHP 的 `password_hash()` 函数进行加密存储，验证时使用 `password_verify()` 函数。

### 加密示例
```php
// 加密密码
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// 验证密码
if (password_verify($inputPassword, $hashedPassword)) {
    // 密码正确
}
```

## 五、PHP数据库操作示例

### 1. 连接数据库
```php
require_once 'db_config.php';
// $conn 已在 db_config.php 中创建
```

### 2. 查询操作
```php
// 查询所有图书
$stmt = $conn->prepare("SELECT * FROM books WHERE status = 1");
$stmt->execute();
$books = $stmt->fetchAll();

// 带参数查询
$stmt = $conn->prepare("SELECT * FROM books WHERE category = :category");
$stmt->bindParam(':category', $category);
$stmt->execute();
$books = $stmt->fetchAll();
```

### 3. 插入操作
```php
// 插入新读者
$stmt = $conn->prepare("INSERT INTO readers (username, password, phone, max_borrow) VALUES (:username, :password, :phone, :max_borrow)");
$stmt->bindParam(':username', $username);
$stmt->bindParam(':password', $hashedPassword);
$stmt->bindParam(':phone', $phone);
$stmt->bindParam(':max_borrow', $maxBorrow);
$stmt->execute();
```

### 4. 更新操作
```php
// 更新图书可借数量
$stmt = $conn->prepare("UPDATE books SET available = :available WHERE id = :id");
$stmt->bindParam(':available', $available);
$stmt->bindParam(':id', $bookId);
$stmt->execute();
```

### 5. 删除操作
```php
// 删除图书（会级联删除相关借阅记录）
$stmt = $conn->prepare("DELETE FROM books WHERE id = :id");
$stmt->bindParam(':id', $bookId);
$stmt->execute();
```

### 6. 事务操作
```php
try {
    $conn->beginTransaction();
    
    // 借阅图书
    $stmt = $conn->prepare("INSERT INTO borrow_records (reader_id, book_id, due_date) VALUES (:reader_id, :book_id, :due_date)");
    $stmt->execute(['reader_id' => $readerId, 'book_id' => $bookId, 'due_date' => $dueDate]);
    
    // 更新图书可借数量
    $stmt = $conn->prepare("UPDATE books SET available = available - 1 WHERE id = :id");
    $stmt->execute(['id' => $bookId]);
    
    $conn->commit();
} catch (Exception $e) {
    $conn->rollBack();
    throw $e;
}
```

## 六、数据同步机制

### 1. 自动更新时间戳
使用 MySQL 的 `ON UPDATE CURRENT_TIMESTAMP` 自动更新 `updated_at` 字段。

### 2. 级联删除
外键设置 `ON DELETE CASCADE`，删除读者或图书时自动删除相关记录。

### 3. 事务保证数据一致性
借阅、归还、预约等操作使用事务，确保数据同步更新。

## 七、初始数据

### 测试账号
- **读者账号**: reader / lzmnb
- **管理员账号**: admin / adminnb666

### 示例图书
已预置10本示例图书，涵盖编程开发、数据库、计算机科学、软件工程等分类。

## 八、安装步骤

1. **创建数据库**
   ```bash
   # 在phpMyAdmin或MySQL客户端执行
   source database_schema.sql
   ```

2. **配置数据库连接**
   - 编辑 `db_config.php` 文件
   - 修改 `$host`, `$dbname`, `$username`, `$password` 为实际配置

3. **生成密码哈希**（可选）
   ```bash
   php generate_password_hash.php
   ```

4. **测试连接**
   - 访问 `login.php` 测试登录功能
   - 使用测试账号验证系统是否正常工作

## 九、注意事项

1. 所有密码必须使用 `password_hash()` 加密存储
2. 执行涉及多个表的操作时使用事务
3. 定期备份数据库
4. 根据实际需求调整索引和字段
5. 生产环境建议使用更复杂的密码和连接池配置

## 十、扩展建议

1. 添加图书评分和评论功能
2. 实现图书推荐算法
3. 添加借阅历史统计
4. 实现逾期自动提醒
5. 添加图书封面图片上传功能