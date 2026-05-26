<?php
$host = 'localhost';
$dbname = 'db_study';
$username = 'root';
$password = '123456';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 创建用户表
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('reader', 'admin') DEFAULT 'reader',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    echo "用户表创建成功<br>";
    
    // 创建图书表
    $sql = "CREATE TABLE IF NOT EXISTS books (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(200) NOT NULL,
        author VARCHAR(100) NOT NULL,
        isbn VARCHAR(20) NOT NULL UNIQUE,
        category VARCHAR(50),
        status ENUM('available', 'borrowed') DEFAULT 'available',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    echo "图书表创建成功<br>";
    
    // 创建借阅记录表
    $sql = "CREATE TABLE IF NOT EXISTS borrows (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        book_id INT NOT NULL,
        borrow_date DATE NOT NULL,
        due_date DATE NOT NULL,
        return_date DATE NULL,
        status ENUM('borrowed', 'returned') DEFAULT 'borrowed',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (book_id) REFERENCES books(id)
    )";
    $conn->exec($sql);
    echo "借阅记录表创建成功<br>";
    
    // 插入测试用户数据
    $stmt = $conn->prepare("INSERT IGNORE INTO users (username, password, role) VALUES (:username, :password, :role)");
    $stmt->execute(['username' => 'admin', 'password' => 'admin123', 'role' => 'admin']);
    $stmt->execute(['username' => 'reader', 'password' => '123456', 'role' => 'reader']);
    echo "测试用户数据插入成功<br>";
    
    // 插入测试图书数据
    $books = [
        ['PHP从入门到精通', '张三', '978-7-115-27579-0', '编程开发', 'available'],
        ['JavaScript高级程序设计', '李四', '978-7-115-36339-7', '编程开发', 'available'],
        ['MySQL技术内幕', '王五', '978-7-111-31250-0', '数据库', 'borrowed'],
        ['算法导论', '赵六', '978-7-111-07554-7', '算法', 'available'],
        ['设计模式', '钱七', '978-7-111-07555-4', '编程开发', 'available'],
        ['深入理解计算机系统', '孙八', '978-7-111-12838-8', '计算机基础', 'borrowed'],
        ['Python编程：从入门到实践', '周九', '978-7-115-42857-7', '编程开发', 'available'],
        ['数据结构与算法分析', '吴十', '978-7-111-12748-3', '算法', 'available'],
    ];
    
    $stmt = $conn->prepare("INSERT IGNORE INTO books (title, author, isbn, category, status) VALUES (:title, :author, :isbn, :category, :status)");
    foreach ($books as $book) {
        $stmt->execute([
            'title' => $book[0],
            'author' => $book[1],
            'isbn' => $book[2],
            'category' => $book[3],
            'status' => $book[4]
        ]);
    }
    echo "测试图书数据插入成功<br>";
    
    echo "<br>数据库初始化完成！";
    
} catch(PDOException $e) {
    echo "数据库初始化失败: " . $e->getMessage();
}
?>