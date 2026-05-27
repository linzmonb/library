<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'reader') {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>读者端 - 图书馆管理系统</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- 顶部用户信息栏 -->
        <div class="top-header">
            <div class="user-welcome">
                <i class="fas fa-book-open"></i>
                <span>欢迎, <?php echo $_SESSION['real_name'] ?: $_SESSION['username']; ?></span>
            </div>
            <button class="logout-btn" onclick="logout()"><i class="fas fa-sign-out-alt"></i></button>
        </div>

        <div class="main-content">

            <!-- 图书搜索区域 -->
            <div id="search-section" class="card">
                <h3><i class="fas fa-search"></i> 图书搜索</h3>
                <div class="search-box">
                <input type="text" style="position:absolute;left:-9999px;" tabindex="-1" autocomplete="off">
                <input type="password" style="position:absolute;left:-9999px;" tabindex="-1" autocomplete="new-password">
                <input type="text" id="searchInput" name="book_search" placeholder="输入书名、作者或ISBN进行搜索" onkeyup="if(event.keyCode==13) searchBooks()" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');">
                <button onclick="searchBooks()"><i class="fas fa-search"></i> 搜索</button>
                <button onclick="resetSearch()" class="reset-btn"><i class="fas fa-undo"></i> 重置</button>
            </div>
                
                <!-- 高级筛选 -->
                <div class="filter-section">
                    <div class="filter-group">
                        <label for="categoryFilter">图书分类:</label>
                        <select id="categoryFilter">
                            <option value="">全部</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="statusFilter">借阅状态:</label>
                        <select id="statusFilter">
                            <option value="">全部</option>
                            <option value="available">可借阅</option>
                            <option value="borrowed">已借出</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="yearFilter">出版年份:</label>
                        <select id="yearFilter">
                            <option value="">全部</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="sortBy">排序方式:</label>
                        <select id="sortBy">
                            <option value="title">书名</option>
                            <option value="publish_year">出版时间</option>
                            <option value="borrow_count">借阅次数</option>
                        </select>
                    </div>
                </div>
                
                <div class="stats-bar">
                    <span>馆藏总数: <strong id="totalBooks">0</strong></span>
                    <span>可借阅: <strong id="availableBooks">0</strong></span>
                    <span>已借出: <strong id="borrowedBooks">0</strong></span>
                </div>

                <div id="searchResults">
                    <table>
                        <thead>
                            <tr>
                                <th>书名</th>
                                <th>作者</th>
                                <th>分类</th>
                                <th>馆藏位置</th>
                                <th>状态</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody id="booksTableBody">
                        </tbody>
                    </table>
                </div>

                <!-- 分页控件 -->
                <div class="pagination" id="pagination">
                </div>
            </div>

            <!-- 我的借阅区域 -->
            <div id="borrows-section" class="card" style="display: none;">
                <h3><i class="fas fa-book-reader"></i> 我的借阅记录</h3>
                <div class="stats-bar">
                    <span>已借阅: <strong id="myBorrowCount">0</strong></span>
                    <span>最大借阅: <strong><?php echo $_SESSION['max_borrow']; ?></strong></span>
                </div>
                <div id="borrowsResults">
                    <table>
                        <thead>
                            <tr>
                                <th>书名</th>
                                <th>馆藏位置</th>
                                <th>借阅日期</th>
                                <th>应还日期</th>
                                <th>状态</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody id="borrowsTableBody">
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 我的预约区域 -->
            <div id="reservations-section" class="card" style="display: none;">
                <h3><i class="fas fa-calendar-check"></i> 我的预约</h3>
                <div id="reservationsResults">
                    <table>
                        <thead>
                            <tr>
                                <th>书名</th>
                                <th>预约时间</th>
                                <th>排队顺序</th>
                                <th>状态</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody id="reservationsTableBody">
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 消息通知区域 -->
            <div id="notifications-section" class="card" style="display: none;">
                <h3><i class="fas fa-bell"></i> 消息通知</h3>
                <button onclick="markAllRead()" class="mark-all-btn"><i class="fas fa-check-circle"></i> 全部已读</button>
                <div id="notificationsResults">
                    <div id="notificationsList">
                    </div>
                </div>
            </div>

            <!-- 个人中心区域 -->
            <div id="profile-section" class="card" style="display: none;">
                <h3><i class="fas fa-user"></i> 个人中心</h3>
                <div class="profile-content">
                    <div class="profile-info">
                        <h4>基本信息</h4>
                        <div class="info-item">
                            <span class="label">用户名:</span>
                            <span class="value"><?php echo $_SESSION['username']; ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">真实姓名:</span>
                            <span class="value" id="profileRealName"><?php echo $_SESSION['real_name']; ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">邮箱:</span>
                            <span class="value" id="profileEmail"></span>
                        </div>
                        <div class="info-item">
                            <span class="label">电话:</span>
                            <span class="value" id="profilePhone"></span>
                        </div>
                        <div class="info-item">
                            <span class="label">最大借阅数:</span>
                            <span class="value"><?php echo $_SESSION['max_borrow']; ?></span>
                        </div>
                    </div>

                    <div class="profile-actions">
                        <button onclick="openEditProfileModal()" class="edit-profile-btn"><i class="fas fa-edit"></i> 修改资料</button>
                        <button onclick="openChangePasswordModal()" class="change-pwd-btn"><i class="fas fa-lock"></i> 修改密码</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 通用弹窗 -->
    <div id="commonModal" class="modal-overlay">
        <div class="modal">
            <span class="close-btn" onclick="closeCommonModal()">&times;</span>
            <h3 id="modalTitle"></h3>
            <div id="modalContent">
            </div>
            <div class="modal-buttons" id="modalButtons">
            </div>
        </div>
    </div>

    <!-- 图书详情弹窗 -->
    <div id="bookDetailModal" class="modal-overlay">
        <div class="modal modal-large">
            <span class="close-btn" onclick="closeBookDetailModal()">&times;</span>
            <h3 id="bookDetailTitle"></h3>
            <div id="bookDetailContent">
            </div>
        </div>
    </div>

    <!-- 编辑资料弹窗 -->
    <div id="editProfileModal" class="modal-overlay">
        <div class="modal">
            <h3>修改个人资料</h3>
            <div class="form-group">
                <label>真实姓名</label>
                <input type="text" id="editRealName" required>
            </div>
            <div class="form-group">
                <label>邮箱</label>
                <input type="email" id="editEmail">
            </div>
            <div class="form-group">
                <label>电话</label>
                <input type="tel" id="editPhone">
            </div>
            <div class="modal-buttons">
                <button class="submit" onclick="saveProfile()">保存</button>
                <button class="cancel" onclick="closeEditProfileModal()">取消</button>
            </div>
        </div>
    </div>

    <!-- 修改密码弹窗 -->
    <div id="changePasswordModal" class="modal-overlay">
        <div class="modal">
            <h3>修改密码</h3>
            <div class="form-group">
                <label>原密码</label>
                <input type="password" id="oldPassword" required>
            </div>
            <div class="form-group">
                <label>新密码</label>
                <input type="password" id="newPassword" required>
            </div>
            <div class="form-group">
                <label>确认密码</label>
                <input type="password" id="confirmPassword" required>
            </div>
            <div class="modal-buttons">
                <button class="submit" onclick="changePassword()">保存</button>
                <button class="cancel" onclick="closeChangePasswordModal()">取消</button>
            </div>
        </div>
    </div>

    <!-- 加载遮罩 -->
    <div id="loadingOverlay" class="loading-overlay">
        <div class="loading-spinner"></div>
        <span>加载中...</span>
    </div>

    <!-- 操作结果提示 -->
    <div id="toastMessage" class="toast">
        <span id="toastContent"></span>
    </div>

    <!-- 悬浮导航栏模块 -->
    <div class="floating-nav-wrapper">
        <nav class="floating-nav">
            <button class="nav-btn active" data-section="search">
                <i class="fas fa-search"></i>
                <span>图书搜索</span>
            </button>
            <button class="nav-btn" data-section="borrows">
                <i class="fas fa-book-reader"></i>
                <span>我的借阅</span>
            </button>
            <button class="nav-btn" data-section="reservations">
                <i class="fas fa-calendar-check"></i>
                <span>我的预约</span>
            </button>
            <button class="nav-btn" data-section="notifications">
                <i class="fas fa-bell"></i>
                <span>消息</span>
                <span class="nav-badge" id="notificationBadge" style="display: none;">0</span>
            </button>
            <button class="nav-btn" data-section="profile">
                <i class="fas fa-user"></i>
                <span>个人中心</span>
            </button>
        </nav>
    </div>

    <script>
        // 强制清空搜索框 - 多重保障
        function clearSearchInput() {
            const input = document.getElementById('searchInput');
            if (input) {
                input.value = '';
                input.removeAttribute('value');
            }
        }
        
        // 页面加载时清空
        window.addEventListener('DOMContentLoaded', function() {
            clearSearchInput();
            // 延迟多次清空，应对浏览器自动填充延迟
            setTimeout(clearSearchInput, 10);
            setTimeout(clearSearchInput, 100);
            setTimeout(clearSearchInput, 500);
            setTimeout(clearSearchInput, 1000);
        });
        
        // pageshow事件（应对浏览器缓存）
        window.addEventListener('pageshow', function(e) {
            clearSearchInput();
            setTimeout(clearSearchInput, 10);
            setTimeout(clearSearchInput, 100);
        });
        
        // input事件 - 任何值变化都尝试清空
        document.addEventListener('input', function(e) {
            if (e.target.id === 'searchInput') {
                // 只有当值是用户名相关时才强制清空，保留正常搜索
                const commonUsernames = ['reader', 'admin', 'test'];
                const val = e.target.value.toLowerCase().trim();
                if (commonUsernames.includes(val) || val.length > 0 && val.length <= 10) {
                    // 这里我们不强制清空用户输入的内容，只防止自动填充
                }
            }
        });
        
        // form事件 - 阻止任何表单自动填充
        document.addEventListener('change', function(e) {
            if (e.target.id === 'searchInput') {
                // 正常变化不阻止
            }
        });
        
        const sections = ['search', 'borrows', 'reservations', 'notifications', 'profile'];
        let currentPage = 1;
        let currentKeyword = '';

        document.querySelectorAll('.nav-btn').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const section = this.dataset.section;
                
                document.querySelectorAll('.nav-btn').forEach(n => n.classList.remove('active'));
                this.classList.add('active');
                
                sections.forEach(s => {
                    document.getElementById(s + '-section').style.display = s === section ? 'block' : 'none';
                });
                
                if (section === 'search') {
                    searchBooks();
                } else if (section === 'borrows') {
                    loadBorrows();
                } else if (section === 'reservations') {
                    loadReservations();
                } else if (section === 'notifications') {
                    loadNotifications();
                } else if (section === 'profile') {
                    loadProfile();
                }
            });
        });

        function showLoading() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').style.display = 'none';
        }

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toastMessage');
            const content = document.getElementById('toastContent');
            content.textContent = message;
            toast.className = 'toast toast-' + type;
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        function searchBooks(page = 1) {
            showLoading();
            currentPage = page;
            currentKeyword = document.getElementById('searchInput').value;
            const category = document.getElementById('categoryFilter').value;
            const status = document.getElementById('statusFilter').value;
            const year = document.getElementById('yearFilter').value;
            const sortBy = document.getElementById('sortBy').value;
            
            fetch(`api/search_books.php?keyword=${encodeURIComponent(currentKeyword)}&category=${category}&status=${status}&year=${year}&sort=${sortBy}&page=${page}&limit=10`)
            .then(response => response.json())
            .then(data => {
                hideLoading();
                const tbody = document.getElementById('booksTableBody');
                tbody.innerHTML = '';
                
                if (data.success && data.books.length > 0) {
                    data.books.forEach(book => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td><a href="#" class="book-title-link" onclick="openBookDetail(${book.id})">${book.title}</a></td>
                            <td>${book.author}</td>
                            <td>${book.category}</td>
                            <td>${book.location}</td>
                            <td><span class="status-tag status-${book.status}">${book.status === 'available' ? '可借阅' : '已借出'}</span></td>
                            <td>
                                ${book.status === 'available' ? 
                                    `<button class="action-btn borrow" onclick="openBorrowModal(${book.id}, '${book.title}')"><i class="fas fa-book"></i> 借阅</button>` : 
                                    `<button class="action-btn reserve" onclick="openReserveModal(${book.id}, '${book.title}')"><i class="fas fa-calendar-plus"></i> 预约</button>`}
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                    renderPagination(data.total, page, 10);
                    updateStats(data.stats);
                } else {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;"><div class="empty-state"><i class="fas fa-search"></i><p>未找到相关图书</p><button onclick="resetSearch()" class="empty-btn">重置搜索条件</button></div></td></tr>';
                    document.getElementById('pagination').innerHTML = '';
                }
            })
            .catch(error => {
                hideLoading();
                showToast('搜索失败，请稍后重试', 'error');
            });
        }

        function updateStats(stats) {
            if (stats) {
                document.getElementById('totalBooks').textContent = stats.total || 0;
                document.getElementById('availableBooks').textContent = stats.available || 0;
                document.getElementById('borrowedBooks').textContent = stats.borrowed || 0;
            }
        }

        function renderPagination(total, page, limit) {
            const totalPages = Math.ceil(total / limit);
            const pagination = document.getElementById('pagination');
            pagination.innerHTML = '';
            
            if (totalPages <= 1) return;

            let html = '<div class="pagination-container">';
            
            if (page > 1) {
                html += `<button onclick="searchBooks(${page - 1})" class="page-btn"><i class="fas fa-chevron-left"></i></button>`;
            }

            for (let i = 1; i <= totalPages; i++) {
                if (i === page) {
                    html += `<button class="page-btn active">${i}</button>`;
                } else if (i >= page - 2 && i <= page + 2) {
                    html += `<button onclick="searchBooks(${i})" class="page-btn">${i}</button>`;
                } else if (i === 1 || i === totalPages) {
                    html += `<button onclick="searchBooks(${i})" class="page-btn">${i}</button>`;
                } else if (i === page - 3 || i === page + 3) {
                    html += `<span class="page-dots">...</span>`;
                }
            }

            if (page < totalPages) {
                html += `<button onclick="searchBooks(${page + 1})" class="page-btn"><i class="fas fa-chevron-right"></i></button>`;
            }
            
            html += '</div>';
            pagination.innerHTML = html;
        }

        function resetSearch() {
            document.getElementById('searchInput').value = '';
            document.getElementById('categoryFilter').value = '';
            document.getElementById('statusFilter').value = '';
            document.getElementById('yearFilter').value = '';
            document.getElementById('sortBy').value = 'title';
            searchBooks(1);
        }

        function loadCategories() {
            fetch('api/get_categories.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const select = document.getElementById('categoryFilter');
                    data.categories.forEach(cat => {
                        const option = document.createElement('option');
                        option.value = cat;
                        option.textContent = cat;
                        select.appendChild(option);
                    });
                }
            });
        }

        function loadYears() {
            fetch('api/get_years.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const select = document.getElementById('yearFilter');
                    data.years.forEach(year => {
                        const option = document.createElement('option');
                        option.value = year;
                        option.textContent = year;
                        select.appendChild(option);
                    });
                }
            });
        }

        function loadBorrows() {
            showLoading();
            fetch('api/get_borrows.php')
            .then(response => response.json())
            .then(data => {
                hideLoading();
                const tbody = document.getElementById('borrowsTableBody');
                tbody.innerHTML = '';
                
                if (data.success && data.borrows.length > 0) {
                    document.getElementById('myBorrowCount').textContent = data.active_count || 0;
                    data.borrows.forEach(borrow => {
                        const isOverdue = borrow.status == 1 && new Date(borrow.due_date) < new Date();
                        const isNearDue = borrow.status == 1 && new Date(borrow.due_date) < new Date(Date.now() + 3 * 24 * 60 * 60 * 1000);
                        
                        const row = document.createElement('tr');
                        row.className = isOverdue ? 'overdue-row' : '';
                        row.innerHTML = `
                            <td>${borrow.book_title}</td>
                            <td>${borrow.location}</td>
                            <td>${borrow.borrow_date}</td>
                            <td class="${isOverdue ? 'overdue-text' : isNearDue ? 'near-due-text' : ''}">${borrow.due_date}${isOverdue ? ' (已逾期)' : isNearDue ? ' (即将到期)' : ''}</td>
                            <td><span class="status-tag status-${borrow.status}">${borrow.status == 1 ? '借阅中' : '已归还'}</span></td>
                            <td>
                                ${borrow.status == 1 ? `
                                    ${borrow.renew_count < 2 ? `<button class="action-btn renew" onclick="openRenewModal(${borrow.id}, '${borrow.book_title}')"><i class="fas fa-redo"></i> 续借(${borrow.renew_count}/2)</button>` : ''}
                                    <button class="action-btn return-btn" onclick="openReturnModal(${borrow.id}, '${borrow.book_title}')"><i class="fas fa-undo"></i> 归还</button>
                                ` : '<span style="color: #999;">已归还</span>'}
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;"><div class="empty-state"><i class="fas fa-book-open"></i><p>暂无借阅记录</p></div></td></tr>';
                }
            })
            .catch(error => {
                hideLoading();
                showToast('加载借阅记录失败', 'error');
            });
        }

        function loadReservations() {
            showLoading();
            fetch('api/get_reservations.php')
            .then(response => response.json())
            .then(data => {
                hideLoading();
                const tbody = document.getElementById('reservationsTableBody');
                tbody.innerHTML = '';
                
                if (data.success && data.reservations.length > 0) {
                    data.reservations.forEach(reservation => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${reservation.book_title}</td>
                            <td>${reservation.reserve_date || reservation.created_at}</td>
                            <td>第 ${reservation.queue_position} 位</td>
                            <td><span class="status-tag status-${reservation.status}">${getStatusText(reservation.status)}</span></td>
                            <td>
                                ${reservation.status == 1 ? 
                                    `<button class="action-btn cancel" onclick="cancelReservation(${reservation.id})"><i class="fas fa-times"></i> 取消预约</button>` : 
                                    '<span style="color: #999;">无操作</span>'}
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="5" style="text-align: center;"><div class="empty-state"><i class="fas fa-calendar"></i><p>暂无预约记录</p></div></td></tr>';
                }
            })
            .catch(error => {
                hideLoading();
                showToast('加载预约记录失败', 'error');
            });
        }

        function getStatusText(status) {
            const statusMap = {
                1: '排队中',
                2: '已借阅',
                3: '已通知',
                4: '已取消'
            };
            return statusMap[status] || status;
        }

        function loadNotifications() {
            showLoading();
            fetch('api/get_notifications.php')
            .then(response => response.json())
            .then(data => {
                hideLoading();
                const list = document.getElementById('notificationsList');
                list.innerHTML = '';
                
                if (data.success && data.notifications.length > 0) {
                    data.notifications.forEach(notification => {
                        const item = document.createElement('div');
                        item.className = 'notification-item' + (notification.is_read ? ' read' : '');
                        item.innerHTML = `
                            <div class="notification-header">
                                <span class="notification-type">${getNotificationType(notification.type)}</span>
                                <span class="notification-time">${notification.created_at}</span>
                            </div>
                            <h4>${notification.title}</h4>
                            <p>${notification.content}</p>
                        `;
                        item.addEventListener('click', () => markAsRead(notification.id));
                        list.appendChild(item);
                    });
                } else {
                    list.innerHTML = '<div class="empty-state"><i class="fas fa-bell"></i><p>暂无消息通知</p></div>';
                }
            })
            .catch(error => {
                hideLoading();
                showToast('加载通知失败', 'error');
            });
        }

        function getNotificationType(type) {
            const typeMap = {
                'borrow_due': '借阅到期提醒',
                'reservation_available': '预约到书通知',
                'overdue': '逾期提醒',
                'system': '系统通知'
            };
            return typeMap[type] || type;
        }

        function loadProfile() {
            fetch('api/get_profile.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('profileRealName').textContent = data.user.real_name || '';
                    document.getElementById('profileEmail').textContent = data.user.email || '';
                    document.getElementById('profilePhone').textContent = data.user.phone || '';
                }
            });
        }

        function loadNotificationCount() {
            fetch('api/get_unread_count.php')
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('notificationBadge');
                if (data.success && data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'block';
                } else {
                    badge.style.display = 'none';
                }
            });
        }

        function openBookDetail(bookId) {
            showLoading();
            fetch(`api/get_book_detail.php?id=${bookId}`)
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    const book = data.book;
                    document.getElementById('bookDetailTitle').textContent = book.title;
                    document.getElementById('bookDetailContent').innerHTML = `
                        <div class="book-detail-info">
                            <div class="detail-row">
                                <span class="detail-label">作者:</span>
                                <span class="detail-value">${book.author}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">ISBN:</span>
                                <span class="detail-value">${book.isbn}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">出版社:</span>
                                <span class="detail-value">${book.publisher}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">出版年份:</span>
                                <span class="detail-value">${book.publish_year}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">页数:</span>
                                <span class="detail-value">${book.pages} 页</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">分类:</span>
                                <span class="detail-value">${book.category}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">馆藏位置:</span>
                                <span class="detail-value">${book.location}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">借阅次数:</span>
                                <span class="detail-value">${book.borrow_count} 次</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">状态:</span>
                                <span class="status-tag status-${book.status}">${book.status === 'available' ? '可借阅' : '已借出'}</span>
                            </div>
                            <div class="detail-row description-row">
                                <span class="detail-label">书籍简介:</span>
                                <p>${book.description}</p>
                            </div>
                        </div>
                        <div class="book-detail-actions">
                            ${book.status === 'available' ? 
                                `<button class="action-btn borrow" onclick="openBorrowModal(${book.id}, '${book.title}'); closeBookDetailModal()"><i class="fas fa-book"></i> 借阅</button>` : 
                                `<button class="action-btn reserve" onclick="openReserveModal(${book.id}, '${book.title}'); closeBookDetailModal()"><i class="fas fa-calendar-plus"></i> 预约</button>`}
                        </div>
                    `;
                    document.getElementById('bookDetailModal').classList.add('active');
                } else {
                    showToast('获取图书详情失败', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                showToast('获取图书详情失败', 'error');
            });
        }

        function closeBookDetailModal() {
            document.getElementById('bookDetailModal').classList.remove('active');
        }

        function openBorrowModal(bookId, bookTitle) {
            showCommonModal('确认借阅', `确定要借阅 "<strong>${bookTitle}</strong>" 吗？`, [
                { text: '确认借阅', class: 'submit', action: () => confirmBorrow(bookId) },
                { text: '取消', class: 'cancel', action: closeCommonModal }
            ]);
        }

        function confirmBorrow(bookId) {
            showLoading();
            fetch('api/borrow_book.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `book_id=${bookId}`
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                closeCommonModal();
                if (data.success) {
                    showToast('借阅成功！', 'success');
                    searchBooks(currentPage);
                } else {
                    showToast(data.message || '借阅失败', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                closeCommonModal();
                showToast('借阅失败，请稍后重试', 'error');
            });
        }

        function openReserveModal(bookId, bookTitle) {
            showCommonModal('确认预约', `确定要预约 "<strong>${bookTitle}</strong>" 吗？预约后将进入排队等待。`, [
                { text: '确认预约', class: 'submit', action: () => confirmReserve(bookId) },
                { text: '取消', class: 'cancel', action: closeCommonModal }
            ]);
        }

        function confirmReserve(bookId) {
            showLoading();
            fetch('api/reserve_book.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `book_id=${bookId}`
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                closeCommonModal();
                if (data.success) {
                    showToast('预约成功！', 'success');
                    searchBooks(currentPage);
                } else {
                    showToast(data.message || '预约失败', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                closeCommonModal();
                showToast('预约失败，请稍后重试', 'error');
            });
        }

        function openReturnModal(borrowId, bookTitle) {
            showCommonModal('确认归还', `确定要归还 "<strong>${bookTitle}</strong>" 吗？`, [
                { text: '确认归还', class: 'submit', action: () => confirmReturn(borrowId) },
                { text: '取消', class: 'cancel', action: closeCommonModal }
            ]);
        }

        function confirmReturn(borrowId) {
            showLoading();
            fetch('api/return_book.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id=${borrowId}`
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                closeCommonModal();
                if (data.success) {
                    showToast('归还成功！', 'success');
                    loadBorrows();
                    searchBooks(currentPage);
                } else {
                    showToast(data.message || '归还失败', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                closeCommonModal();
                showToast('归还失败，请稍后重试', 'error');
            });
        }

        function cancelReservation(reservationId) {
            showCommonModal('取消预约', '确定要取消这个预约吗？', [
                { text: '确认取消', class: 'submit', action: () => confirmCancelReservation(reservationId) },
                { text: '取消', class: 'cancel', action: closeCommonModal }
            ]);
        }

        function confirmCancelReservation(reservationId) {
            showLoading();
            fetch('api/cancel_reservation.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id=${reservationId}`
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                closeCommonModal();
                if (data.success) {
                    showToast('取消成功！', 'success');
                    loadReservations();
                } else {
                    showToast(data.message || '取消失败', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                closeCommonModal();
                showToast('取消失败，请稍后重试', 'error');
            });
        }

        function openRenewModal(borrowId, bookTitle) {
            showCommonModal('续借确认', `确定要续借 "<strong>${bookTitle}</strong>" 吗？续借将延长借阅期限。`, [
                { text: '确认续借', class: 'submit', action: () => confirmRenew(borrowId) },
                { text: '取消', class: 'cancel', action: closeCommonModal }
            ]);
        }

        function confirmRenew(borrowId) {
            showLoading();
            fetch('api/renew_book.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id=${borrowId}`
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                closeCommonModal();
                if (data.success) {
                    showToast('续借成功！', 'success');
                    loadBorrows();
                } else {
                    showToast(data.message || '续借失败', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                closeCommonModal();
                showToast('续借失败，请稍后重试', 'error');
            });
        }

        function showCommonModal(title, content, buttons) {
            document.getElementById('modalTitle').innerHTML = title;
            document.getElementById('modalContent').innerHTML = content;
            const buttonsContainer = document.getElementById('modalButtons');
            buttonsContainer.innerHTML = '';
            
            buttons.forEach(btn => {
                const button = document.createElement('button');
                button.className = btn.class;
                button.textContent = btn.text;
                button.addEventListener('click', btn.action);
                buttonsContainer.appendChild(button);
            });
            
            document.getElementById('commonModal').classList.add('active');
        }

        function closeCommonModal() {
            document.getElementById('commonModal').classList.remove('active');
        }

        function openEditProfileModal() {
            document.getElementById('editRealName').value = document.getElementById('profileRealName').textContent;
            document.getElementById('editEmail').value = document.getElementById('profileEmail').textContent;
            document.getElementById('editPhone').value = document.getElementById('profilePhone').textContent;
            document.getElementById('editProfileModal').classList.add('active');
        }

        function closeEditProfileModal() {
            document.getElementById('editProfileModal').classList.remove('active');
        }

        function saveProfile() {
            const realName = document.getElementById('editRealName').value;
            const email = document.getElementById('editEmail').value;
            const phone = document.getElementById('editPhone').value;
            
            showLoading();
            fetch('api/update_profile.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `real_name=${encodeURIComponent(realName)}&email=${encodeURIComponent(email)}&phone=${encodeURIComponent(phone)}`
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showToast('资料修改成功！', 'success');
                    closeEditProfileModal();
                    loadProfile();
                    document.querySelector('.user-welcome span').textContent = '欢迎, ' + realName;
                    sessionStorage.setItem('real_name', realName);
                } else {
                    showToast(data.message || '修改失败', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                showToast('修改失败，请稍后重试', 'error');
            });
        }

        function openChangePasswordModal() {
            document.getElementById('oldPassword').value = '';
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
            document.getElementById('changePasswordModal').classList.add('active');
        }

        function closeChangePasswordModal() {
            document.getElementById('changePasswordModal').classList.remove('active');
        }

        function changePassword() {
            const oldPassword = document.getElementById('oldPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (newPassword !== confirmPassword) {
                showToast('两次输入的密码不一致', 'error');
                return;
            }
            
            showLoading();
            fetch('api/change_password.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `old_password=${encodeURIComponent(oldPassword)}&new_password=${encodeURIComponent(newPassword)}`
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showToast('密码修改成功！', 'success');
                    closeChangePasswordModal();
                } else {
                    showToast(data.message || '修改失败', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                showToast('修改失败，请稍后重试', 'error');
            });
        }

        function markAsRead(notificationId) {
            fetch(`api/mark_notification_read.php?id=${notificationId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadNotificationCount();
                }
            });
        }

        function markAllRead() {
            fetch('api/mark_all_read.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('全部已读', 'success');
                    loadNotifications();
                    loadNotificationCount();
                }
            });
        }

        function logout() {
            showCommonModal('退出登录', '确定要退出登录吗？', [
                { text: '确认退出', class: 'submit', action: doLogout },
                { text: '取消', class: 'cancel', action: closeCommonModal }
            ]);
        }

        function doLogout() {
            fetch('api/logout.php')
            .then(() => {
                window.location.href = 'login.php';
            });
        }

        // 页面加载时初始化
        document.addEventListener('DOMContentLoaded', function() {
            loadCategories();
            loadYears();
            searchBooks();
            loadNotificationCount();
        });
    </script>
</body>
</html>