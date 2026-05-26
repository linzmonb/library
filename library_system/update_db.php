<?php
require_once 'db_config.php';

try {
    // 更新用户表，添加真实姓名、邮箱、电话等字段
    $sql = "ALTER TABLE users ADD COLUMN real_name VARCHAR(100) DEFAULT ''";
    $conn->exec($sql);
    echo "添加real_name字段成功<br>";

    $sql = "ALTER TABLE users ADD COLUMN email VARCHAR(100) DEFAULT ''";
    $conn->exec($sql);
    echo "添加email字段成功<br>";

    $sql = "ALTER TABLE users ADD COLUMN phone VARCHAR(20) DEFAULT ''";
    $conn->exec($sql);
    echo "添加phone字段成功<br>";

    $sql = "ALTER TABLE users ADD COLUMN max_borrow INT DEFAULT 5";
    $conn->exec($sql);
    echo "添加max_borrow字段成功<br>";

    // 更新图书表，添加出版社、页数、馆藏位置、出版年份、借阅次数等字段
    $sql = "ALTER TABLE books ADD COLUMN publisher VARCHAR(100) DEFAULT ''";
    $conn->exec($sql);
    echo "添加publisher字段成功<br>";

    $sql = "ALTER TABLE books ADD COLUMN description TEXT";
    $conn->exec($sql);
    echo "添加description字段成功<br>";

    $sql = "ALTER TABLE books ADD COLUMN pages INT DEFAULT 0";
    $conn->exec($sql);
    echo "添加pages字段成功<br>";

    $sql = "ALTER TABLE books ADD COLUMN location VARCHAR(100) DEFAULT ''";
    $conn->exec($sql);
    echo "添加location字段成功<br>";

    $sql = "ALTER TABLE books ADD COLUMN publish_year YEAR DEFAULT NULL";
    $conn->exec($sql);
    echo "添加publish_year字段成功<br>";

    $sql = "ALTER TABLE books ADD COLUMN borrow_count INT DEFAULT 0";
    $conn->exec($sql);
    echo "添加borrow_count字段成功<br>";

    // 更新借阅表，添加续借次数字段
    $sql = "ALTER TABLE borrows ADD COLUMN renew_count INT DEFAULT 0";
    $conn->exec($sql);
    echo "添加renew_count字段成功<br>";

    // 创建预约表
    $sql = "CREATE TABLE IF NOT EXISTS reservations (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        book_id INT NOT NULL,
        status ENUM('pending', 'approved', 'cancelled', 'completed') DEFAULT 'pending',
        queue_position INT DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (book_id) REFERENCES books(id),
        UNIQUE KEY unique_reservation (user_id, book_id)
    )";
    $conn->exec($sql);
    echo "创建reservations表成功<br>";

    // 创建消息通知表
    $sql = "CREATE TABLE IF NOT EXISTS notifications (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        type ENUM('borrow_due', 'reservation_available', 'overdue', 'system') DEFAULT 'system',
        title VARCHAR(200) NOT NULL,
        content TEXT NOT NULL,
        is_read BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )";
    $conn->exec($sql);
    echo "创建notifications表成功<br>";

    // 更新测试用户数据
    $stmt = $conn->prepare("UPDATE users SET real_name = :name, email = :email, phone = :phone WHERE username = :username");
    $stmt->execute(['name' => '管理员', 'email' => 'admin@library.com', 'phone' => '13800138000', 'username' => 'admin']);
    $stmt->execute(['name' => '读者用户', 'email' => 'reader@library.com', 'phone' => '13900139000', 'username' => 'reader']);
    echo "更新用户数据成功<br>";

    // 更新测试图书数据
    $books_info = [
        ['PHP从入门到精通', '清华大学出版社', '本书详细介绍PHP语言的基础知识和高级应用，适合PHP初学者学习。', 450, 'A区-1楼-01书架', 2020],
        ['JavaScript高级程序设计', '人民邮电出版社', '深入理解JavaScript语言机制，掌握高级编程技巧。', 520, 'A区-1楼-02书架', 2019],
        ['MySQL技术内幕', '机械工业出版社', '深入剖析MySQL数据库的内部机制和性能优化。', 380, 'B区-2楼-01书架', 2018],
        ['算法导论', '机械工业出版社', '经典算法教材，涵盖各种算法设计与分析。', 480, 'B区-2楼-02书架', 2012],
        ['设计模式', '机械工业出版社', '介绍GoF设计模式，提升代码设计能力。', 320, 'A区-1楼-03书架', 2010],
        ['深入理解计算机系统', '机械工业出版社', '从程序员视角深入理解计算机系统的本质概念。', 550, 'B区-2楼-03书架', 2016],
        ['Python编程：从入门到实践', '人民邮电出版社', 'Python入门经典，理论与实践相结合。', 420, 'A区-1楼-04书架', 2021],
        ['数据结构与算法分析', '机械工业出版社', '数据结构与算法的经典教材。', 400, 'B区-2楼-04书架', 2014],
    ];

    $stmt = $conn->prepare("UPDATE books SET publisher = :publisher, description = :description, pages = :pages, location = :location, publish_year = :year WHERE title = :title");
    foreach ($books_info as $book) {
        $stmt->execute([
            'publisher' => $book[1],
            'description' => $book[2],
            'pages' => $book[3],
            'location' => $book[4],
            'year' => $book[5],
            'title' => $book[0]
        ]);
    }
    echo "更新图书数据成功<br>";

    echo "<br>数据库更新完成！";

} catch(PDOException $e) {
    echo "数据库更新失败: " . $e->getMessage();
}
?>