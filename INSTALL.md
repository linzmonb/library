# 图书馆管理系统 - 安装指南

## 1. 系统要求
- PHP 7.0+
- MySQL 5.7+
- Web服务器（Apache/Nginx/PHPStudy等）

## 2. 数据库导入

### 方法一：使用 phpMyAdmin
1. 打开 phpMyAdmin
2. 点击「导入」
3. 选择 `database.sql` 文件
4. 点击「执行」

### 方法二：使用命令行
```bash
mysql -u root -p < database.sql
```

### 方法三：使用 install_database.php
直接在浏览器访问 `install_database.php` 即可自动安装。

## 3. 配置数据库

1. 复制 `db_config.example.php` 为 `db_config.php`
2. 编辑 `db_config.php`，修改数据库连接信息：
```php
$host = 'localhost';     // 数据库主机
$username = 'root';     // 数据库用户名
$password = '123456';   // 数据库密码
$dbname = 'library_system';  // 数据库名
```

## 4. 默认账号

### 读者账号
- 用户名：`reader`
- 密码：`lzmnb`

### 管理员账号
- 用户名：`admin`
- 密码：`adminnb666`

## 5. 访问系统
- 访问 `cartoon_login.php` 登录
- 或访问 `login.php` 自动跳转

## 6. 数据同步（重要！）

每次在系统中添加/修改/删除数据后，请运行数据同步脚本，将最新数据同步到 `database.sql` 文件中：

### 方式一：浏览器访问
访问：`http://localhost/library_system/sync_database.php`

### 方式二：命令行运行
```bash
php sync_database.php
```

## 数据库结构
- `admins` - 管理员表
- `readers` - 读者表
- `books` - 图书表（72 本）
- `borrow_records` - 借阅记录表
- `reservation_records` - 预约记录表
- `notifications` - 通知表
