<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: admin_dashboard.php');
    } else {
        header('Location: reader_dashboard.php');
    }
    exit();
}

// 重定向到卡通风格登录页面
header('Location: cartoon_login.php');
exit();
?>