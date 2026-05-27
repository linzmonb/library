<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>图书馆管理系统 - 管理员后台</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* iOS风格侧边栏 */
        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 260px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border-right: 1px solid rgba(0, 0, 0, 0.06);
            padding: 24px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }

        .admin-logo {
            padding: 0 24px 24px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            margin-bottom: 24px;
        }

        .admin-logo h2 {
            color: var(--text-primary);
            font-size: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-logo h2 i {
            color: var(--primary-color);
            font-size: 24px;
        }

        .admin-menu {
            padding: 0 12px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            margin-bottom: 6px;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 14px;
        }

        .menu-item:hover {
            background: rgba(139, 156, 247, 0.12);
            color: var(--primary-color);
        }

        .menu-item.active {
            background: var(--primary-gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(139, 156, 247, 0.35);
        }

        .menu-item i {
            width: 20px;
            text-align: center;
            font-size: 18px;
        }

        .admin-main {
            flex: 1;
            margin-left: 260px;
            padding: 24px 32px;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .admin-header h1 {
            color: var(--text-primary);
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .admin-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
        }

        /* 统计卡片网格 */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            font-size: 28px;
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, #8b9cf7 0%, #667eea 100%);
            color: white;
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #86efac 0%, #4ade80 100%);
            color: white;
        }

        .stat-icon.orange {
            background: linear-gradient(135deg, #fdba74 0%, #fb923c 100%);
            color: white;
        }

        .stat-icon.red {
            background: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
            color: white;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        .stat-label {
            font-size: 14px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        /* 图表区域 */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }

        .chart-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 24px;
            padding: 28px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }

        .chart-card h3 {
            color: var(--text-primary);
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-container {
            height: 280px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .category-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .category-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            background: rgba(139, 156, 247, 0.08);
            border-radius: 12px;
        }

        .category-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .category-color {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .category-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .category-count {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary-color);
        }

        /* 页面切换动画 */
        .page-content {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .page-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* 表格增强样式 */
        .table-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 24px;
            padding: 28px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            overflow-x: auto;
        }

        /* 用户详情弹窗 */
        .user-detail-modal {
            max-width: 700px !important;
        }

        .user-detail-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        }

        .user-detail-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 32px;
        }

        .user-detail-info h3 {
            font-size: 22px;
            margin-bottom: 6px;
        }

        .user-detail-info p {
            color: var(--text-secondary);
            font-size: 14px;
        }

        .user-detail-section {
            margin-bottom: 24px;
        }

        .user-detail-section h4 {
            color: var(--text-primary);
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .detail-field {
            background: rgba(139, 156, 247, 0.08);
            padding: 16px;
            border-radius: 16px;
        }

        .detail-field label {
            display: block;
            font-size: 12px;
            color: var(--text-tertiary);
            margin-bottom: 6px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-field .value {
            font-size: 15px;
            color: var(--text-primary);
            font-weight: 600;
        }

        /* 响应式 */
        @media (max-width: 1024px) {
            .charts-section {
                grid-template-columns: 1fr;
            }
            
            .admin-sidebar {
                width: 200px;
            }
            
            .admin-main {
                margin-left: 200px;
            }
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .admin-sidebar.open {
                transform: translateX(0);
            }
            
            .admin-main {
                margin-left: 0;
                padding: 20px 16px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .user-detail-grid {
                grid-template-columns: 1fr;
            }
        }

        .mobile-menu-btn {
            display: none;
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 14px;
            cursor: pointer;
            font-size: 20px;
        }

        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: flex;
            }
        }
    </style>
</head>
<body>
    <div class="background"></div>
    
    <div class="admin-container">
        <!-- 侧边栏 -->
        <aside class="admin-sidebar" id="sidebar">
            <div class="admin-logo">
                <h2><i class="fas fa-book-reader"></i> 管理中心</h2>
            </div>
            <nav class="admin-menu">
                <div class="menu-item active" data-page="dashboard">
                    <i class="fas fa-chart-line"></i>
                    <span>数据统计</span>
                </div>
                <div class="menu-item" data-page="books">
                    <i class="fas fa-book"></i>
                    <span>图书管理</span>
                </div>
                <div class="menu-item" data-page="users">
                    <i class="fas fa-users"></i>
                    <span>用户管理</span>
                </div>
                <div class="menu-item" data-page="borrow">
                    <i class="fas fa-hand-holding-book"></i>
                    <span>借还管理</span>
                </div>
            </nav>
        </aside>

        <!-- 主内容区 -->
        <main class="admin-main">
            <header class="admin-header">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <button class="mobile-menu-btn" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 id="pageTitle">数据统计中心</h1>
                </div>
                <div class="admin-user">
                    <div style="text-align: right;">
                        <p style="font-weight: 600; color: var(--text-primary); font-size: 14px;"><?php echo htmlspecialchars($_SESSION['real_name'] ?? '管理员'); ?></p>
                        <p style="font-size: 12px; color: var(--text-tertiary);">系统管理员</p>
                    </div>
                    <div class="admin-avatar">
                        <?php echo mb_substr($_SESSION['real_name'] ?? '管', 0, 1); ?>
                    </div>
                    <button class="logout-btn" onclick="logout()" style="margin-left: 16px;">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>退出</span>
                    </button>
                </div>
            </header>

            <!-- 数据统计页面 -->
            <div class="page-content active" id="page-dashboard">
                <!-- 统计卡片 -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="stat-number" id="totalBooks">0</div>
                        <div class="stat-label">图书总数</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-number" id="availableBooks">0</div>
                        <div class="stat-label">可借图书</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="fas fa-hand-holding"></i>
                        </div>
                        <div class="stat-number" id="borrowedBooks">0</div>
                        <div class="stat-label">已借出</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon red">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="stat-number" id="overdueBooks">0</div>
                        <div class="stat-label">逾期图书</div>
                    </div>
                </div>

                <!-- 图表区域 -->
                <div class="charts-section">
                    <div class="chart-card">
                        <h3><i class="fas fa-chart-bar"></i> 借阅趋势</h3>
                        <div class="chart-container">
                            <canvas id="borrowChart"></canvas>
                        </div>
                    </div>
                    <div class="chart-card">
                        <h3><i class="fas fa-chart-pie"></i> 图书分类</h3>
                        <div class="category-list" id="categoryList">
                            <!-- 动态生成 -->
                        </div>
                    </div>
                </div>

                <!-- 最近活动 -->
                <div class="table-card">
                    <h3 style="margin-bottom: 20px; color: var(--text-primary); font-size: 18px; font-weight: 700;">
                        <i class="fas fa-clock" style="color: var(--primary-color); margin-right: 10px;"></i>
                        最近借阅
                    </h3>
                    <table>
                        <thead>
                            <tr>
                                <th>图书</th>
                                <th>借阅人</th>
                                <th>借阅日期</th>
                                <th>应还日期</th>
                                <th>状态</th>
                            </tr>
                        </thead>
                        <tbody id="recentBorrows">
                            <!-- 动态生成 -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 图书管理页面 -->
            <div class="page-content" id="page-books">
                <div class="table-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
                        <h3 style="margin-bottom: 0; color: var(--text-primary); font-size: 20px; font-weight: 700;">
                            <i class="fas fa-book" style="color: var(--primary-color); margin-right: 10px;"></i>
                            图书管理
                        </h3>
                        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                            <input type="text" id="bookSearch" placeholder="搜索图书..." style="padding: 12px 18px; border: 1px solid rgba(0, 0, 0, 0.1); border-radius: 12px; width: 280px; outline: none; transition: all 0.3s;">
                            <select id="bookCategoryFilter" style="padding: 12px 18px; border: 1px solid rgba(0, 0, 0, 0.1); border-radius: 12px; outline: none;">
                                <option value="">全部分类</option>
                            </select>
                            <button class="action-btn" style="background: var(--primary-gradient); color: white; border: none;" onclick="openAddBookModal()">
                                <i class="fas fa-plus"></i> 添加图书
                            </button>
                        </div>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>书名</th>
                                <th>作者</th>
                                <th>ISBN</th>
                                <th>分类</th>
                                <th>库存</th>
                                <th>可借</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody id="booksTable">
                            <!-- 动态生成 -->
                        </tbody>
                    </table>
                    <div class="pagination" id="booksPagination">
                        <!-- 动态生成 -->
                    </div>
                </div>
            </div>

            <!-- 用户管理页面 -->
            <div class="page-content" id="page-users">
                <div class="table-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
                        <h3 style="margin-bottom: 0; color: var(--text-primary); font-size: 20px; font-weight: 700;">
                            <i class="fas fa-users" style="color: var(--primary-color); margin-right: 10px;"></i>
                            用户管理
                        </h3>
                        <input type="text" id="userSearch" placeholder="搜索用户..." style="padding: 12px 18px; border: 1px solid rgba(0, 0, 0, 0.1); border-radius: 12px; width: 280px; outline: none;">
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>账号</th>
                                <th>真实姓名</th>
                                <th>电话</th>
                                <th>邮箱</th>
                                <th>借阅数</th>
                                <th>状态</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody id="usersTable">
                            <!-- 动态生成 -->
                        </tbody>
                    </table>
                    <div class="pagination" id="usersPagination">
                        <!-- 动态生成 -->
                    </div>
                </div>
            </div>

            <!-- 借还管理页面 -->
            <div class="page-content" id="page-borrow">
                <div class="table-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
                        <h3 style="margin-bottom: 0; color: var(--text-primary); font-size: 20px; font-weight: 700;">
                            <i class="fas fa-hand-holding-book" style="color: var(--primary-color); margin-right: 10px;"></i>
                            借还管理
                        </h3>
                        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                            <select id="borrowStatusFilter" style="padding: 12px 18px; border: 1px solid rgba(0, 0, 0, 0.1); border-radius: 12px; outline: none;">
                                <option value="">全部状态</option>
                                <option value="1">借阅中</option>
                                <option value="2">已归还</option>
                                <option value="3">逾期</option>
                            </select>
                        </div>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>图书</th>
                                <th>借阅人</th>
                                <th>借阅日期</th>
                                <th>应还日期</th>
                                <th>归还日期</th>
                                <th>续借次数</th>
                                <th>状态</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody id="borrowTable">
                            <!-- 动态生成 -->
                        </tbody>
                    </table>
                    <div class="pagination" id="borrowPagination">
                        <!-- 动态生成 -->
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- 添加/编辑图书弹窗 -->
    <div class="modal-overlay" id="bookModal">
        <div class="modal">
            <span class="close-btn" onclick="closeBookModal()">&times;</span>
            <h3 id="bookModalTitle">添加图书</h3>
            <form id="bookForm">
                <input type="hidden" id="bookId">
                <div class="form-group">
                    <label>书名 *</label>
                    <input type="text" id="bookTitle" required>
                </div>
                <div class="form-group">
                    <label>作者 *</label>
                    <input type="text" id="bookAuthor" required>
                </div>
                <div class="form-group">
                    <label>ISBN *</label>
                    <input type="text" id="bookIsbn" required>
                </div>
                <div class="form-group">
                    <label>分类 *</label>
                    <input type="text" id="bookCategory" required>
                </div>
                <div class="form-group">
                    <label>馆藏位置</label>
                    <input type="text" id="bookLocation">
                </div>
                <div class="form-group">
                    <label>库存数量 *</label>
                    <input type="number" id="bookTotal" min="0" required>
                </div>
                <div class="form-group">
                    <label>出版年份</label>
                    <input type="number" id="bookPublishYear">
                </div>
                <div class="form-group">
                    <label>出版社</label>
                    <input type="text" id="bookPublisher">
                </div>
                <div class="form-group">
                    <label>图书简介</label>
                    <textarea id="bookDescription" rows="3" style="width: 100%; padding: 12px; border: 1px solid rgba(0,0,0,0.1); border-radius: 12px; resize: vertical; outline: none;"></textarea>
                </div>
                <div class="modal-buttons">
                    <button type="button" class="cancel" onclick="closeBookModal()">取消</button>
                    <button type="submit" class="submit">保存</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 用户详情弹窗 -->
    <div class="modal-overlay" id="userDetailModal">
        <div class="modal user-detail-modal">
            <span class="close-btn" onclick="closeUserDetailModal()">&times;</span>
            <div class="user-detail-header">
                <div class="user-detail-avatar" id="userDetailAvatar">用</div>
                <div class="user-detail-info">
                    <h3 id="userDetailName">用户名</h3>
                    <p id="userDetailEmail">email@example.com</p>
                </div>
            </div>
            
            <div class="user-detail-section">
                <h4><i class="fas fa-info-circle" style="color: var(--primary-color);"></i> 基本信息</h4>
                <div class="user-detail-grid">
                    <div class="detail-field">
                        <label>账号</label>
                        <div class="value" id="userDetailUsername">-</div>
                    </div>
                    <div class="detail-field">
                        <label>真实姓名</label>
                        <div class="value" id="userDetailRealName">-</div>
                    </div>
                    <div class="detail-field">
                        <label>电话</label>
                        <div class="value" id="userDetailPhone">-</div>
                    </div>
                    <div class="detail-field">
                        <label>注册时间</label>
                        <div class="value" id="userDetailRegDate">-</div>
                    </div>
                    <div class="detail-field">
                        <label>当前借阅</label>
                        <div class="value" id="userDetailCurrentBorrow">-</div>
                    </div>
                    <div class="detail-field">
                        <label>账号状态</label>
                        <div class="value" id="userDetailStatus">-</div>
                    </div>
                </div>
            </div>

            <div class="user-detail-section">
                <h4><i class="fas fa-book" style="color: var(--primary-color);"></i> 借阅记录</h4>
                <div id="userBorrowList" style="max-height: 300px; overflow-y: auto;">
                    <!-- 动态生成 -->
                </div>
            </div>

            <div class="modal-buttons">
                <button class="cancel" onclick="closeUserDetailModal()">关闭</button>
                <button class="submit" style="background: rgba(253, 186, 116, 0.2); color: #b45309;" onclick="showResetPasswordModal()">
                    <i class="fas fa-key"></i> 重置密码
                </button>
                <button class="submit" id="toggleUserStatusBtn" onclick="toggleUserStatus()">
                    <i class="fas fa-ban"></i> <span id="toggleUserStatusText">禁用账号</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 重置密码弹窗 -->
    <div class="modal-overlay" id="resetPasswordModal">
        <div class="modal">
            <span class="close-btn" onclick="closeResetPasswordModal()">&times;</span>
            <h3>重置用户密码</h3>
            <form id="resetPasswordForm">
                <input type="hidden" id="resetUserId">
                <div class="form-group">
                    <label>新密码</label>
                    <input type="password" id="newPassword" required minlength="6">
                </div>
                <div class="form-group">
                    <label>确认密码</label>
                    <input type="password" id="confirmNewPassword" required minlength="6">
                </div>
                <div class="modal-buttons">
                    <button type="button" class="cancel" onclick="closeResetPasswordModal()">取消</button>
                    <button type="submit" class="submit">确认重置</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Toast 消息 -->
    <div class="toast" id="toast"></div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let currentUserId = null;
        let borrowChart = null;

        // 页面切换
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function() {
                const page = this.dataset.page;
                
                document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
                
                document.querySelectorAll('.page-content').forEach(p => p.classList.remove('active'));
                document.getElementById('page-' + page).classList.add('active');
                
                const titles = {
                    dashboard: '数据统计中心',
                    books: '图书管理',
                    users: '用户管理',
                    borrow: '借还管理'
                };
                document.getElementById('pageTitle').textContent = titles[page];
                
                if (page === 'dashboard') loadDashboard();
                if (page === 'books') loadBooks();
                if (page === 'users') loadUsers();
                if (page === 'borrow') loadBorrows();
                
                if (window.innerWidth <= 768) {
                    document.getElementById('sidebar').classList.remove('open');
                }
            });
        });

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }

        // Toast 显示
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = 'toast toast-' + type;
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        // 加载统计数据
        async function loadDashboard() {
            try {
                const response = await fetch('api/admin_get_stats.php');
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('totalBooks').textContent = data.stats.totalBooks;
                    document.getElementById('availableBooks').textContent = data.stats.availableBooks;
                    document.getElementById('borrowedBooks').textContent = data.stats.borrowedBooks;
                    document.getElementById('overdueBooks').textContent = data.stats.overdueBooks;
                    
                    // 渲染图表
                    renderBorrowChart(data.stats.monthlyData);
                    
                    // 渲染分类
                    renderCategories(data.stats.categories);
                    
                    // 渲染最近借阅
                    renderRecentBorrows(data.recentBorrows);
                }
            } catch (error) {
                console.error(error);
                showToast('加载数据失败', 'error');
            }
        }

        // 渲染借阅趋势图
        function renderBorrowChart(data) {
            const ctx = document.getElementById('borrowChart').getContext('2d');
            
            if (borrowChart) {
                borrowChart.destroy();
            }
            
            borrowChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.map(item => item.month),
                    datasets: [{
                        label: '借阅数量',
                        data: data.map(item => item.count),
                        borderColor: '#8b9cf7',
                        backgroundColor: 'rgba(139, 156, 247, 0.15)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#8b9cf7',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 3,
                        pointRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }

        // 渲染分类列表
        function renderCategories(categories) {
            const colors = ['#8b9cf7', '#86efac', '#fdba74', '#f87171', '#c4b5fd', '#67e8f9'];
            const container = document.getElementById('categoryList');
            container.innerHTML = categories.map((cat, i) => `
                <div class="category-item">
                    <div class="category-info">
                        <div class="category-color" style="background: ${colors[i % colors.length]}"></div>
                        <span class="category-name">${cat.category}</span>
                    </div>
                    <span class="category-count">${cat.count}</span>
                </div>
            `).join('');
        }

        // 渲染最近借阅
        function renderRecentBorrows(borrows) {
            const tbody = document.getElementById('recentBorrows');
            if (borrows.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 40px; color: var(--text-tertiary);">暂无借阅记录</td></tr>';
                return;
            }
            
            tbody.innerHTML = borrows.map(b => {
                let statusClass = 'status-borrowed';
                let statusText = '借阅中';
                if (b.status == 2) {
                    statusClass = 'status-approved';
                    statusText = '已归还';
                } else if (b.status == 3) {
                    statusClass = 'status-pending';
                    statusText = '逾期';
                }
                
                return `
                    <tr>
                        <td><span class="book-title-link">${b.bookTitle}</span></td>
                        <td>${b.realName}</td>
                        <td>${b.borrowDate}</td>
                        <td>${b.dueDate}</td>
                        <td><span class="status-tag ${statusClass}">${statusText}</span></td>
                    </tr>
                `;
            }).join('');
        }

        // 加载图书列表
        let currentBookPage = 1;
        async function loadBooks(page = 1) {
            currentBookPage = page;
            const search = document.getElementById('bookSearch').value;
            const category = document.getElementById('bookCategoryFilter').value;
            
            try {
                const response = await fetch(`api/admin_get_books.php?page=${page}&search=${encodeURIComponent(search)}&category=${encodeURIComponent(category)}`);
                const data = await response.json();
                
                if (data.success) {
                    renderBooks(data.books);
                    renderPagination('booksPagination', data.totalPages, page, loadBooks);
                    
                    if (page === 1) {
                        updateCategoryFilter(data.categories);
                    }
                }
            } catch (error) {
                console.error(error);
                showToast('加载图书失败', 'error');
            }
        }

        function renderBooks(books) {
            const tbody = document.getElementById('booksTable');
            if (books.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 40px; color: var(--text-tertiary);">暂无图书</td></tr>';
                return;
            }
            
            tbody.innerHTML = books.map(book => `
                <tr>
                    <td><span class="book-title-link">${book.title}</span></td>
                    <td>${book.author}</td>
                    <td>${book.isbn}</td>
                    <td><span class="status-tag status-reserved">${book.category}</span></td>
                    <td>${book.total}</td>
                    <td><span class="status-tag ${book.available > 0 ? 'status-available' : 'status-borrowed'}">${book.available}</span></td>
                    <td>
                        <button class="action-btn" style="background: rgba(139, 156, 247, 0.15); color: #8b9cf7; border: none;" onclick="openEditBookModal(${book.id})">
                            <i class="fas fa-edit"></i> 编辑
                        </button>
                        <button class="action-btn" style="background: rgba(239, 68, 68, 0.15); color: #ef4444; border: none;" onclick="deleteBook(${book.id})">
                            <i class="fas fa-trash"></i> 删除
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        function updateCategoryFilter(categories) {
            const select = document.getElementById('bookCategoryFilter');
            const currentValue = select.value;
            select.innerHTML = '<option value="">全部分类</option>' + 
                categories.map(c => `<option value="${c}">${c}</option>`).join('');
            select.value = currentValue;
        }

        // 图书搜索
        let bookSearchTimeout;
        document.getElementById('bookSearch').addEventListener('input', function() {
            clearTimeout(bookSearchTimeout);
            bookSearchTimeout = setTimeout(() => loadBooks(1), 300);
        });

        document.getElementById('bookCategoryFilter').addEventListener('change', function() {
            loadBooks(1);
        });

        // 添加/编辑图书弹窗
        function openAddBookModal() {
            document.getElementById('bookModalTitle').textContent = '添加图书';
            document.getElementById('bookForm').reset();
            document.getElementById('bookId').value = '';
            document.getElementById('bookModal').classList.add('active');
        }

        async function openEditBookModal(id) {
            try {
                const response = await fetch(`api/admin_get_book.php?id=${id}`);
                const data = await response.json();
                
                if (data.success) {
                    const book = data.book;
                    document.getElementById('bookModalTitle').textContent = '编辑图书';
                    document.getElementById('bookId').value = book.id;
                    document.getElementById('bookTitle').value = book.title;
                    document.getElementById('bookAuthor').value = book.author;
                    document.getElementById('bookIsbn').value = book.isbn;
                    document.getElementById('bookCategory').value = book.category;
                    document.getElementById('bookLocation').value = book.location || '';
                    document.getElementById('bookTotal').value = book.total;
                    document.getElementById('bookPublishYear').value = book.publishYear || '';
                    document.getElementById('bookPublisher').value = book.publisher || '';
                    document.getElementById('bookDescription').value = book.description || '';
                    document.getElementById('bookModal').classList.add('active');
                }
            } catch (error) {
                console.error(error);
                showToast('加载图书信息失败', 'error');
            }
        }

        function closeBookModal() {
            document.getElementById('bookModal').classList.remove('active');
        }

        // 保存图书
        document.getElementById('bookForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            
            try {
                const response = await fetch('api/admin_save_book.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                
                if (result.success) {
                    showToast(result.message);
                    closeBookModal();
                    loadBooks(currentBookPage);
                } else {
                    showToast(result.message, 'error');
                }
            } catch (error) {
                console.error(error);
                showToast('保存失败', 'error');
            }
        });

        // 删除图书
        async function deleteBook(id) {
            if (!confirm('确定要删除这本图书吗？')) return;
            
            try {
                const response = await fetch('api/admin_delete_book.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                const result = await response.json();
                
                if (result.success) {
                    showToast('删除成功');
                    loadBooks(currentBookPage);
                } else {
                    showToast(result.message, 'error');
                }
            } catch (error) {
                console.error(error);
                showToast('删除失败', 'error');
            }
        }

        // 加载用户列表
        let currentUserPage = 1;
        async function loadUsers(page = 1) {
            currentUserPage = page;
            const search = document.getElementById('userSearch').value;
            
            try {
                const response = await fetch(`api/admin_get_users.php?page=${page}&search=${encodeURIComponent(search)}`);
                const data = await response.json();
                
                if (data.success) {
                    renderUsers(data.users);
                    renderPagination('usersPagination', data.totalPages, page, loadUsers);
                }
            } catch (error) {
                console.error(error);
                showToast('加载用户失败', 'error');
            }
        }

        function renderUsers(users) {
            const tbody = document.getElementById('usersTable');
            if (users.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 40px; color: var(--text-tertiary);">暂无用户</td></tr>';
                return;
            }
            
            tbody.innerHTML = users.map(user => `
                <tr>
                    <td><span class="book-title-link">${user.username}</span></td>
                    <td>${user.realName}</td>
                    <td>${user.phone || '-'}</td>
                    <td>${user.email || '-'}</td>
                    <td><span class="status-tag status-borrowed">${user.currentBorrowCount}</span></td>
                    <td><span class="status-tag ${user.status == 1 ? 'status-available' : 'status-pending'}">${user.status == 1 ? '正常' : '禁用'}</span></td>
                    <td>
                        <button class="action-btn" style="background: rgba(139, 156, 247, 0.15); color: #8b9cf7; border: none;" onclick="openUserDetail(${user.id})">
                            <i class="fas fa-eye"></i> 详情
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        // 用户搜索
        let userSearchTimeout;
        document.getElementById('userSearch').addEventListener('input', function() {
            clearTimeout(userSearchTimeout);
            userSearchTimeout = setTimeout(() => loadUsers(1), 300);
        });

        // 用户详情
        async function openUserDetail(userId) {
            currentUserId = userId;
            try {
                const response = await fetch(`api/admin_get_user_detail.php?id=${userId}`);
                const data = await response.json();
                
                if (data.success) {
                    const user = data.user;
                    document.getElementById('userDetailAvatar').textContent = user.realName.charAt(0);
                    document.getElementById('userDetailName').textContent = user.realName;
                    document.getElementById('userDetailEmail').textContent = user.email || '未设置邮箱';
                    document.getElementById('userDetailUsername').textContent = user.username;
                    document.getElementById('userDetailRealName').textContent = user.realName;
                    document.getElementById('userDetailPhone').textContent = user.phone || '-';
                    document.getElementById('userDetailRegDate').textContent = user.createdAt;
                    document.getElementById('userDetailCurrentBorrow').textContent = user.currentBorrowCount;
                    document.getElementById('userDetailStatus').textContent = user.status == 1 ? '正常' : '禁用';
                    
                    const statusBtn = document.getElementById('toggleUserStatusBtn');
                    const statusText = document.getElementById('toggleUserStatusText');
                    if (user.status == 1) {
                        statusBtn.style.background = 'rgba(239, 68, 68, 0.15)';
                        statusBtn.style.color = '#ef4444';
                        statusText.textContent = '禁用账号';
                    } else {
                        statusBtn.style.background = 'rgba(134, 239, 172, 0.2)';
                        statusBtn.style.color = '#16a34a';
                        statusText.textContent = '启用账号';
                    }
                    
                    renderUserBorrows(data.borrows);
                    document.getElementById('userDetailModal').classList.add('active');
                }
            } catch (error) {
                console.error(error);
                showToast('加载用户详情失败', 'error');
            }
        }

        function renderUserBorrows(borrows) {
            const container = document.getElementById('userBorrowList');
            if (borrows.length === 0) {
                container.innerHTML = '<p style="color: var(--text-tertiary); text-align: center; padding: 20px;">暂无借阅记录</p>';
                return;
            }
            
            container.innerHTML = borrows.map(b => {
                let statusClass = 'status-borrowed';
                let statusText = '借阅中';
                if (b.status == 2) {
                    statusClass = 'status-approved';
                    statusText = '已归还';
                } else if (b.status == 3) {
                    statusClass = 'status-pending';
                    statusText = '逾期';
                }
                
                return `
                    <div style="padding: 14px; background: rgba(139, 156, 247, 0.08); border-radius: 12px; margin-bottom: 10px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <span style="font-weight: 600; color: var(--text-primary);">${b.bookTitle}</span>
                            <span class="status-tag ${statusClass}">${statusText}</span>
                        </div>
                        <div style="display: flex; gap: 16px; font-size: 13px; color: var(--text-secondary);">
                            <span><i class="fas fa-calendar"></i> 借阅: ${b.borrowDate}</span>
                            <span><i class="fas fa-calendar-times"></i> 应还: ${b.dueDate}</span>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function closeUserDetailModal() {
            document.getElementById('userDetailModal').classList.remove('active');
            currentUserId = null;
        }

        // 切换用户状态
        async function toggleUserStatus() {
            if (!currentUserId) return;
            
            try {
                const response = await fetch('api/admin_toggle_user_status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: currentUserId })
                });
                const result = await response.json();
                
                if (result.success) {
                    showToast(result.message);
                    openUserDetail(currentUserId);
                    loadUsers(currentUserPage);
                } else {
                    showToast(result.message, 'error');
                }
            } catch (error) {
                console.error(error);
                showToast('操作失败', 'error');
            }
        }

        // 重置密码
        function showResetPasswordModal() {
            document.getElementById('resetPasswordForm').reset();
            document.getElementById('resetUserId').value = currentUserId;
            document.getElementById('resetPasswordModal').classList.add('active');
        }

        function closeResetPasswordModal() {
            document.getElementById('resetPasswordModal').classList.remove('active');
        }

        document.getElementById('resetPasswordForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const newPassword = document.getElementById('newPassword').value;
            const confirmNewPassword = document.getElementById('confirmNewPassword').value;
            
            if (newPassword !== confirmNewPassword) {
                showToast('两次密码不一致', 'error');
                return;
            }
            
            try {
                const response = await fetch('api/admin_reset_password.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        id: currentUserId,
                        password: newPassword
                    })
                });
                const result = await response.json();
                
                if (result.success) {
                    showToast('密码重置成功');
                    closeResetPasswordModal();
                } else {
                    showToast(result.message, 'error');
                }
            } catch (error) {
                console.error(error);
                showToast('重置失败', 'error');
            }
        });

        // 加载借还记录
        let currentBorrowPage = 1;
        async function loadBorrows(page = 1) {
            currentBorrowPage = page;
            const status = document.getElementById('borrowStatusFilter').value;
            
            try {
                const response = await fetch(`api/admin_get_borrows.php?page=${page}&status=${status}`);
                const data = await response.json();
                
                if (data.success) {
                    renderBorrows(data.borrows);
                    renderPagination('borrowPagination', data.totalPages, page, loadBorrows);
                }
            } catch (error) {
                console.error(error);
                showToast('加载借阅记录失败', 'error');
            }
        }

        function renderBorrows(borrows) {
            const tbody = document.getElementById('borrowTable');
            if (borrows.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 40px; color: var(--text-tertiary);">暂无借阅记录</td></tr>';
                return;
            }
            
            tbody.innerHTML = borrows.map(b => {
                let statusClass = 'status-borrowed';
                let statusText = '借阅中';
                if (b.status == 2) {
                    statusClass = 'status-approved';
                    statusText = '已归还';
                } else if (b.status == 3) {
                    statusClass = 'status-pending';
                    statusText = '逾期';
                }
                
                const actionButtons = b.status == 1 ? `
                    <button class="action-btn" style="background: rgba(253, 186, 116, 0.2); color: #b45309; border: none;" onclick="renewBorrow(${b.id})">
                        <i class="fas fa-redo"></i> 续借
                    </button>
                    <button class="action-btn" style="background: rgba(134, 239, 172, 0.2); color: #16a34a; border: none;" onclick="returnBorrow(${b.id})">
                        <i class="fas fa-undo"></i> 归还
                    </button>
                ` : '<span style="color: var(--text-tertiary);">-</span>';
                
                return `
                    <tr class="${b.status == 3 ? 'overdue-row' : ''}">
                        <td><span class="book-title-link">${b.bookTitle}</span></td>
                        <td>${b.realName}</td>
                        <td>${b.borrowDate}</td>
                        <td class="${b.status == 3 ? 'overdue-text' : ''}">${b.dueDate}</td>
                        <td>${b.returnDate || '-'}</td>
                        <td>${b.renewCount || 0}</td>
                        <td><span class="status-tag ${statusClass}">${statusText}</span></td>
                        <td>${actionButtons}</td>
                    </tr>
                `;
            }).join('');
        }

        document.getElementById('borrowStatusFilter').addEventListener('change', function() {
            loadBorrows(1);
        });

        // 续借
        async function renewBorrow(id) {
            if (!confirm('确定要续借吗？')) return;
            
            try {
                const response = await fetch('api/admin_renew.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                const result = await response.json();
                
                if (result.success) {
                    showToast('续借成功');
                    loadBorrows(currentBorrowPage);
                } else {
                    showToast(result.message, 'error');
                }
            } catch (error) {
                console.error(error);
                showToast('续借失败', 'error');
            }
        }

        // 归还
        async function returnBorrow(id) {
            if (!confirm('确定要归还吗？')) return;
            
            try {
                const response = await fetch('api/admin_return.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                const result = await response.json();
                
                if (result.success) {
                    showToast('归还成功');
                    loadBorrows(currentBorrowPage);
                    loadDashboard();
                } else {
                    showToast(result.message, 'error');
                }
            } catch (error) {
                console.error(error);
                showToast('归还失败', 'error');
            }
        }

        // 分页渲染
        function renderPagination(containerId, totalPages, currentPage, callback) {
            const container = document.getElementById(containerId);
            if (totalPages <= 1) {
                container.innerHTML = '';
                return;
            }
            
            let html = '<div class="pagination-container">';
            
            if (currentPage > 1) {
                html += `<button class="page-btn" onclick="${callback.name}(${currentPage - 1})"><i class="fas fa-chevron-left"></i></button>`;
            }
            
            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                    html += `<button class="page-btn ${i === currentPage ? 'active' : ''}" onclick="${callback.name}(${i})">${i}</button>`;
                } else if (i === currentPage - 3 || i === currentPage + 3) {
                    html += '<span class="page-dots">...</span>';
                }
            }
            
            if (currentPage < totalPages) {
                html += `<button class="page-btn" onclick="${callback.name}(${currentPage + 1})"><i class="fas fa-chevron-right"></i></button>`;
            }
            
            html += '</div>';
            container.innerHTML = html;
        }

        // 退出登录
        function logout() {
            fetch('api/logout.php').then(() => {
                window.location.href = 'login.php';
            });
        }

        // 点击弹窗外部关闭
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                }
            });
        });

        // 初始化
        document.addEventListener('DOMContentLoaded', function() {
            loadDashboard();
        });
    </script>
</body>
</html>
