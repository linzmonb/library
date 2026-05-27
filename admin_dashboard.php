<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理员后台 - 图书馆管理系统</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <h2>管理中心</h2>
            <nav>
                <ul>
                    <li><a href="#" class="active" data-section="stats">数据统计</a></li>
                    <li><a href="#" data-section="books">图书管理</a></li>
                    <li><a href="#" data-section="borrow-management">借还管理</a></li>
                </ul>
            </nav>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>管理员后台</h1>
                <button class="logout-btn" onclick="logout()">退出登录</button>
            </div>

            <!-- 数据统计区域 -->
            <div id="stats-section">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="number" id="totalBooks">0</div>
                        <div class="label">图书总数</div>
                    </div>
                    <div class="stat-card">
                        <div class="number" id="availableBooks">0</div>
                        <div class="label">可借图书</div>
                    </div>
                    <div class="stat-card">
                        <div class="number" id="borrowedBooks">0</div>
                        <div class="label">已借出</div>
                    </div>
                    <div class="stat-card">
                        <div class="number" id="totalBorrows">0</div>
                        <div class="label">借阅总量</div>
                    </div>
                </div>
            </div>

            <!-- 图书管理区域 -->
            <div id="books-section" class="card" style="display: none;">
                <h3>图书管理</h3>
                <div class="search-box">
                <input type="text" style="position:absolute;left:-9999px;" tabindex="-1" autocomplete="off">
                <input type="password" style="position:absolute;left:-9999px;" tabindex="-1" autocomplete="new-password">
                <input type="text" id="bookSearchInput" name="admin_book_search" placeholder="搜索图书" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');">
                <button onclick="searchBooksAdmin()">搜索</button>
                <button onclick="openAddBookModal()" style="background: #4ecdc4;">添加图书</button>
            </div>
                <table>
                    <thead>
                        <tr>
                            <th>书名</th>
                            <th>作者</th>
                            <th>ISBN</th>
                            <th>分类</th>
                            <th>状态</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody id="adminBooksTableBody">
                    </tbody>
                </table>
            </div>

            <!-- 借还管理区域 -->
            <div id="borrow-management-section" class="card" style="display: none;">
                <h3>借还管理</h3>
                <div class="search-box">
                <input type="text" style="position:absolute;left:-9999px;" tabindex="-1" autocomplete="off">
                <input type="password" style="position:absolute;left:-9999px;" tabindex="-1" autocomplete="new-password">
                <input type="text" id="borrowSearchInput" name="borrow_record_search" placeholder="搜索借阅记录" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');">
                <button onclick="searchBorrows()">搜索</button>
            </div>
                <table>
                    <thead>
                        <tr>
                            <th>书名</th>
                            <th>借阅人</th>
                            <th>借阅日期</th>
                            <th>应还日期</th>
                            <th>状态</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody id="borrowsManagementTableBody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 添加/编辑图书弹窗 -->
    <div id="bookModal" class="modal-overlay">
        <div class="modal">
            <h3 id="modalTitle">添加图书</h3>
            <input type="hidden" id="bookIdInput">
            <div class="form-group">
                <label>书名</label>
                <input type="text" id="bookTitleInput" required>
            </div>
            <div class="form-group">
                <label>作者</label>
                <input type="text" id="bookAuthorInput" required>
            </div>
            <div class="form-group">
                <label>ISBN</label>
                <input type="text" id="bookIsbnInput" required>
            </div>
            <div class="form-group">
                <label>分类</label>
                <input type="text" id="bookCategoryInput" required>
            </div>
            <div class="modal-buttons">
                <button class="submit" onclick="saveBook()">保存</button>
                <button class="cancel" onclick="closeBookModal()">取消</button>
            </div>
        </div>
    </div>

    <script>
        // 强制清空所有搜索框 - 多重保障
        function clearAllSearchInputs() {
            const bookSearchInput = document.getElementById('bookSearchInput');
            const borrowSearchInput = document.getElementById('borrowSearchInput');
            if (bookSearchInput) {
                bookSearchInput.value = '';
                bookSearchInput.removeAttribute('value');
            }
            if (borrowSearchInput) {
                borrowSearchInput.value = '';
                borrowSearchInput.removeAttribute('value');
            }
        }
        
        // 页面加载时清空
        window.addEventListener('DOMContentLoaded', function() {
            clearAllSearchInputs();
            // 延迟多次清空，应对浏览器自动填充延迟
            setTimeout(clearAllSearchInputs, 10);
            setTimeout(clearAllSearchInputs, 100);
            setTimeout(clearAllSearchInputs, 500);
            setTimeout(clearAllSearchInputs, 1000);
        });
        
        // pageshow事件（应对浏览器缓存）
        window.addEventListener('pageshow', function(e) {
            clearAllSearchInputs();
            setTimeout(clearAllSearchInputs, 10);
            setTimeout(clearAllSearchInputs, 100);
        });
        
        // input事件监听
        document.addEventListener('input', function(e) {
            // 正常输入不阻止
        });
        
        const sections = ['stats', 'books', 'borrow-management'];
        
        document.querySelectorAll('.sidebar nav ul li a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const section = this.dataset.section;
                
                document.querySelectorAll('.sidebar nav ul li a').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                
                sections.forEach(s => {
                    document.getElementById(s + '-section').style.display = s === section ? 'block' : 'none';
                });
                
                if (section === 'stats') loadStats();
                if (section === 'books') searchBooksAdmin();
                if (section === 'borrow-management') searchBorrows();
            });
        });

        function loadStats() {
            fetch('api/get_stats.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('totalBooks').textContent = data.stats.total_books;
                    document.getElementById('availableBooks').textContent = data.stats.available_books;
                    document.getElementById('borrowedBooks').textContent = data.stats.borrowed_books;
                    document.getElementById('totalBorrows').textContent = data.stats.total_borrows;
                }
            });
        }

        function searchBooksAdmin() {
            const keyword = document.getElementById('bookSearchInput').value || '';
            
            fetch('api/search_books.php?keyword=' + encodeURIComponent(keyword))
            .then(response => response.json())
            .then(data => {
                const tbody = document.getElementById('adminBooksTableBody');
                tbody.innerHTML = '';
                
                if (data.success && data.books.length > 0) {
                    data.books.forEach(book => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${book.title}</td>
                            <td>${book.author}</td>
                            <td>${book.isbn}</td>
                            <td>${book.category}</td>
                            <td>${book.status === 'available' ? '可借阅' : '已借出'}</td>
                            <td>
                                <button class="action-btn edit" onclick="openEditBookModal(${book.id}, '${book.title}', '${book.author}', '${book.isbn}', '${book.category}')">编辑</button>
                                <button class="action-btn delete" onclick="deleteBook(${book.id})">删除</button>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">未找到相关图书</td></tr>';
                }
            });
        }

        function searchBorrows() {
            const keyword = document.getElementById('borrowSearchInput').value || '';
            
            fetch('api/search_borrows.php?keyword=' + encodeURIComponent(keyword))
            .then(response => response.json())
            .then(data => {
                const tbody = document.getElementById('borrowsManagementTableBody');
                tbody.innerHTML = '';
                
                if (data.success && data.borrows.length > 0) {
                    data.borrows.forEach(borrow => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${borrow.book_title}</td>
                            <td>${borrow.username}</td>
                            <td>${borrow.borrow_date}</td>
                            <td>${borrow.due_date}</td>
                            <td>${borrow.status == 1 ? '借阅中' : '已归还'}</td>
                            <td>
                                ${borrow.status == 1 ? 
                                    `<button class="action-btn return" onclick="returnBook(${borrow.id})">归还</button>` : 
                                    '<span style="color: #999;">已归还</span>'}
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">未找到借阅记录</td></tr>';
                }
            });
        }

        function openAddBookModal() {
            document.getElementById('modalTitle').textContent = '添加图书';
            document.getElementById('bookIdInput').value = '';
            document.getElementById('bookTitleInput').value = '';
            document.getElementById('bookAuthorInput').value = '';
            document.getElementById('bookIsbnInput').value = '';
            document.getElementById('bookCategoryInput').value = '';
            document.getElementById('bookModal').classList.add('active');
        }

        function openEditBookModal(id, title, author, isbn, category) {
            document.getElementById('modalTitle').textContent = '编辑图书';
            document.getElementById('bookIdInput').value = id;
            document.getElementById('bookTitleInput').value = title;
            document.getElementById('bookAuthorInput').value = author;
            document.getElementById('bookIsbnInput').value = isbn;
            document.getElementById('bookCategoryInput').value = category;
            document.getElementById('bookModal').classList.add('active');
        }

        function closeBookModal() {
            document.getElementById('bookModal').classList.remove('active');
        }

        function saveBook() {
            const id = document.getElementById('bookIdInput').value;
            const title = document.getElementById('bookTitleInput').value;
            const author = document.getElementById('bookAuthorInput').value;
            const isbn = document.getElementById('bookIsbnInput').value;
            const category = document.getElementById('bookCategoryInput').value;
            
            fetch('api/save_book.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${id}&title=${encodeURIComponent(title)}&author=${encodeURIComponent(author)}&isbn=${encodeURIComponent(isbn)}&category=${encodeURIComponent(category)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(id ? '修改成功！' : '添加成功！');
                    closeBookModal();
                    searchBooksAdmin();
                } else {
                    alert('保存失败: ' + data.message);
                }
            });
        }

        function deleteBook(id) {
            if (confirm('确定要删除这本图书吗？')) {
                fetch('api/delete_book.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `id=${id}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('删除成功！');
                        searchBooksAdmin();
                    } else {
                        alert('删除失败: ' + data.message);
                    }
                });
            }
        }

        function returnBook(id) {
            if (confirm('确定要归还这本书吗？')) {
                fetch('api/return_book.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `id=${id}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('归还成功！');
                        searchBorrows();
                    } else {
                        alert('归还失败: ' + data.message);
                    }
                });
            }
        }

        function logout() {
            fetch('api/logout.php')
            .then(() => {
                window.location.href = 'login.php';
            });
        }

        // 页面加载时显示统计数据
        loadStats();
    </script>
</body>
</html>