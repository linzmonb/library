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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'db_config.php';
    
    if (isset($_POST['action']) && $_POST['action'] === 'register') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];
        $phone = $_POST['phone'];
        
        try {
            $stmt = $conn->prepare("SELECT * FROM readers WHERE username = :username");
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => false, 'message' => '用户名已存在']);
                exit();
            }
            
            $stmt = $conn->prepare("SELECT * FROM readers WHERE phone = :phone");
            $stmt->bindParam(':phone', $phone);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => false, 'message' => '手机号已被注册']);
                exit();
            }
            
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("INSERT INTO readers (username, password, real_name, phone, max_borrow, status) VALUES (:username, :password, :real_name, :phone, 5, 1)");
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':real_name', $username);
            $stmt->bindParam(':phone', $phone);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => '注册成功，请登录']);
            } else {
                echo json_encode(['success' => false, 'message' => '注册失败']);
            }
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => '注册失败']);
        }
        exit();
    }
    
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']) ? $_POST['remember'] : 'off';
    
    try {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username = :username AND status = 1");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $admin['password'])) {
                $_SESSION['user_id'] = $admin['id'];
                $_SESSION['username'] = $admin['username'];
                $_SESSION['real_name'] = $admin['real_name'];
                $_SESSION['role'] = 'admin';
                
                if ($remember === 'on') {
                    setcookie('remember_username', $username, time() + (30 * 24 * 60 * 60), '/');
                } else {
                    setcookie('remember_username', '', time() - 3600, '/');
                }
                
                echo json_encode(['success' => true, 'redirect' => 'admin_dashboard.php']);
                exit();
            }
        }
        
        $stmt = $conn->prepare("SELECT * FROM readers WHERE username = :username AND status = 1");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $reader = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $reader['password'])) {
                $_SESSION['user_id'] = $reader['id'];
                $_SESSION['username'] = $reader['username'];
                $_SESSION['real_name'] = $reader['real_name'];
                $_SESSION['role'] = 'reader';
                $_SESSION['max_borrow'] = $reader['max_borrow'];
                
                if ($remember === 'on') {
                    setcookie('remember_username', $username, time() + (30 * 24 * 60 * 60), '/');
                } else {
                    setcookie('remember_username', '', time() - 3600, '/');
                }
                
                echo json_encode(['success' => true, 'redirect' => 'reader_dashboard.php']);
                exit();
            }
        }
        
        echo json_encode(['success' => false, 'message' => '用户名或密码错误']);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => '登录失败']);
    }
    exit();
}

header('Content-Type: text/html; charset=UTF-8');

$readerAccount = 'reader / 123456';
$adminAccount = 'admin / 123456';

try {
    require_once 'db_config.php';
    
    $stmt = $conn->prepare("SELECT username FROM readers WHERE status = 1 ORDER BY id ASC LIMIT 1");
    $stmt->execute();
    if ($stmt->rowCount() > 0) {
        $reader = $stmt->fetch(PDO::FETCH_ASSOC);
        $readerAccount = $reader['username'] . ' / 123456';
    }
    
    $stmt = $conn->prepare("SELECT username FROM admins WHERE status = 1 ORDER BY id ASC LIMIT 1");
    $stmt->execute();
    if ($stmt->rowCount() > 0) {
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        $adminAccount = $admin['username'] . ' / 123456';
    }
} catch(PDOException $e) {
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>图书馆管理系统 - 登录</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; min-height: 100vh; overflow: hidden; }
        
        .cartoon-login-container { display: flex; width: 100%; height: 100vh; }
        
        .cartoon-area {
            flex: 1; background: #e8e8e8; display: flex; flex-direction: column;
            justify-content: flex-end; align-items: center; position: relative;
            overflow: hidden; padding-bottom: 8%;
        }
        
        .characters-container { position: relative; width: 520px; height: 380px; }
        
        .character {
            position: absolute; bottom: 0; transition: all 0.12s ease-out;
            transform-origin: bottom center;
        }
        
        .character-orange { left: 10px; width: 180px; height: 220px; z-index: 1; }
        .orange-body { width: 180px; height: 220px; background: #ff7043; border-radius: 90px 90px 0 0; position: relative; }
        
        .character-purple { left: 140px; width: 90px; height: 280px; z-index: 4; }
        .purple-body { width: 90px; height: 280px; background: #9c27b0; border-radius: 10px; position: relative; }
        
        .character-black { left: 200px; width: 65px; height: 250px; z-index: 3; }
        .black-body { width: 65px; height: 250px; background: #212121; border-radius: 8px; position: relative; }
        
        .character-yellow { left: 245px; width: 130px; height: 190px; z-index: 2; }
        .yellow-body { width: 130px; height: 190px; background: #ffd54f; border-radius: 16px; position: relative; }
        
        .eyes { position: absolute; display: flex; gap: 16px; transition: transform 0.08s ease; }
        
        .character-orange .eyes { top: 65px; left: 50%; transform: translateX(-50%); gap: 28px; }
        .character-purple .eyes { top: 100px; left: 50%; transform: translateX(-50%); gap: 18px; }
        .character-black .eyes { top: 90px; left: 50%; transform: translateX(-50%); gap: 14px; }
        .character-yellow .eyes { top: 55px; left: 50%; transform: translateX(-50%); gap: 22px; }
        
        .eye {
            width: 26px; height: 26px; background: #fff; border-radius: 50%;
            position: relative; overflow: hidden; transition: all 0.08s ease;
        }
        
        .character-purple .eye { width: 22px; height: 22px; }
        .character-yellow .eye { width: 22px; height: 22px; }
        
        .pupil {
            width: 14px; height: 14px; background: #212121; border-radius: 50%;
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -50%); transition: all 0.06s ease-out;
        }
        
        .character-purple .pupil { width: 10px; height: 10px; }
        .character-yellow .pupil { width: 10px; height: 10px; }
        
        .eye.closed { background: transparent; border-top: 3px solid #212121; border-radius: 50% 50% 0 0; height: 8px; }
        .character-black .eye.closed { border-top-color: #fff; }
        .eye.closed .pupil { display: none; }
        
        .eye.squinted { height: 6px; border-radius: 3px; overflow: hidden; }
        .eye.squinted .pupil { transform: translate(-50%, -50%) scale(0.5); }
        
        .mouth { position: absolute; transition: all 0.2s ease; }
        
        .character-orange .mouth { bottom: 50px; left: 50%; transform: translateX(-50%); width: 48px; height: 16px; border-radius: 0 0 28px 28px; background: #bf360c; }
        .character-purple .mouth { bottom: 70px; left: 50%; transform: translateX(-50%); width: 26px; height: 10px; border-radius: 13px; background: #6a1b9a; }
        .character-black .mouth { bottom: 60px; left: 50%; transform: translateX(-50%); width: 20px; height: 8px; border-radius: 0 0 10px 10px; background: #757575; }
        .character-yellow .mouth { bottom: 50px; left: 50%; transform: translateX(-50%); width: 30px; height: 4px; background: #e65100; border-radius: 2px; }
        
        .character.curious .mouth { border-radius: 50%; height: 16px; }
        .character.sad .mouth { border-radius: 20px 20px 0 0 !important; transform: translateX(-50%) rotate(180deg); }
        .character.happy .mouth { height: 16px; }
        .character.surprised .pupil { width: 14px; height: 14px; }
        .character-black.surprised .pupil { width: 14px; height: 14px; }
        
        .form-area { flex: 1; background: #ffffff; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 40px; }
        
        .form-box { width: 100%; max-width: 380px; padding: 32px 40px; }
        
        .form-box .system-title { text-align: center; font-size: 24px; font-weight: 800; color: #212121; margin-bottom: 40px; letter-spacing: 2px; }
        
        .form-box h2 { text-align: center; font-size: 26px; font-weight: 700; color: #212121; margin-bottom: 8px; }
        
        .form-box .subtitle { text-align: center; color: #757575; font-size: 14px; margin-bottom: 36px; }
        
        .input-group { margin-bottom: 28px; }
        
        .input-group label { display: block; color: #424242; font-size: 13px; font-weight: 500; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .input-wrapper { position: relative; border-bottom: 2px solid #e0e0e0; transition: border-color 0.2s ease; }
        .input-wrapper:focus-within { border-color: #212121; }
        
        .input-wrapper input {
            width: 100%; padding: 12px 0; border: none; background: transparent;
            font-size: 15px; color: #212121; outline: none; font-family: inherit;
        }
        
        .input-wrapper input::placeholder { color: #bdbdbd; }
        
        .password-toggle {
            position: absolute; right: 0; top: 50%; transform: translateY(-50%);
            background: none; border: none; color: #bdbdbd; cursor: pointer;
            font-size: 16px; padding: 4px; transition: color 0.2s ease;
        }
        
        .password-toggle:hover { color: #212121; }
        
        .form-options { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; }
        
        .remember-me { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .remember-me input { width: 16px; height: 16px; accent-color: #212121; }
        .remember-me span { color: #616161; font-size: 13px; }
        
        .forgot-password { color: #616161; text-decoration: none; font-size: 13px; }
        .forgot-password:hover { text-decoration: underline; }
        
        .login-btn {
            width: 100%; padding: 15px; background: #212121; border: none;
            border-radius: 16px; color: #fff; font-size: 15px; font-weight: 600;
            cursor: pointer; transition: all 0.2s ease;
        }
        
        .login-btn:hover { background: #424242; transform: translateY(-1px); }
        .login-btn:active { transform: scale(0.98); }
        
        .register-link { text-align: center; margin-top: 28px; }
        .register-link span { color: #757575; font-size: 13px; }
        .register-link a { color: #212121; text-decoration: none; font-weight: 600; }
        .register-link a:hover { text-decoration: underline; }
        
        .error-message { color: #e53935; text-align: center; margin-top: 16px; font-size: 13px; min-height: 18px; }
        
        .footer-text { text-align: center; margin-top: 32px; padding-top: 24px; border-top: 1px solid #f5f5f5; }
        .footer-text span { display: block; color: #bdbdbd; font-size: 11px; margin-bottom: 4px; }
        
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5); display: flex; justify-content: center;
            align-items: center; opacity: 0; visibility: hidden;
            transition: all 0.3s ease; z-index: 1000;
        }
        
        .modal-overlay.active { opacity: 1; visibility: visible; }
        
        .modal {
            background: #fff; border-radius: 20px; padding: 32px;
            width: 90%; max-width: 400px; position: relative;
            transform: translateY(-20px); transition: transform 0.3s ease;
        }
        
        .modal-overlay.active .modal { transform: translateY(0); }
        
        .close-btn {
            position: absolute; top: 16px; right: 16px; font-size: 24px;
            color: #9e9e9e; cursor: pointer; width: 32px; height: 32px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%; transition: all 0.2s ease;
        }
        
        .close-btn:hover { background: #f5f5f5; color: #616161; }
        
        .modal h3 { font-size: 20px; color: #212121; margin-bottom: 24px; text-align: center; }
        
        .modal .form-group { margin-bottom: 20px; }
        .modal .form-group label { display: block; color: #616161; font-size: 13px; margin-bottom: 8px; }
        .modal .form-group input {
            width: 100%; padding: 12px 0; border: none; border-bottom: 2px solid #e0e0e0;
            font-size: 14px; outline: none; transition: border-color 0.2s ease;
            background: transparent;
        }
        
        .modal .form-group input:focus { border-color: #212121; }
        
        .modal-buttons { display: flex; gap: 12px; margin-top: 28px; }
        .modal-buttons button {
            flex: 1; padding: 12px; border: none; border-radius: 12px;
            font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s ease;
        }
        
        .modal-buttons .cancel { background: #f5f5f5; color: #616161; }
        .modal-buttons .cancel:hover { background: #eee; }
        .modal-buttons .submit { background: #212121; color: #fff; }
        .modal-buttons .submit:hover { background: #424242; }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0) rotate(0deg) scale(1); }
            20% { transform: translateY(-35px) rotate(-3deg) scale(1.05); }
            40% { transform: translateY(-8px) rotate(2deg) scale(1); }
            60% { transform: translateY(-28px) rotate(-2deg) scale(1.03); }
            80% { transform: translateY(-5px) rotate(1deg) scale(1); }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0) rotate(0deg); }
            10% { transform: translateX(-15px) rotate(-8deg); }
            20% { transform: translateX(15px) rotate(8deg); }
            30% { transform: translateX(-12px) rotate(-6deg); }
            40% { transform: translateX(12px) rotate(6deg); }
            50% { transform: translateX(-8px) rotate(-4deg); }
            60% { transform: translateX(8px) rotate(4deg); }
            70% { transform: translateX(-5px) rotate(-3deg); }
            80% { transform: translateX(5px) rotate(3deg); }
            90% { transform: translateX(-3px) rotate(-2deg); }
        }
        
        @keyframes wiggle {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-15deg) translateY(-10px); }
            50% { transform: rotate(15deg) translateY(-10px); }
            75% { transform: rotate(-10deg) translateY(-5px); }
        }
        
        @keyframes jump {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-30px) scale(1.1); }
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .character.bounce { animation: bounce 1s ease-in-out infinite; }
        .character.shake { animation: shake 0.6s ease-in-out infinite; }
        .character.wiggle { animation: wiggle 0.6s ease-in-out; }
        .character.jump { animation: jump 0.5s ease-in-out; }
        .character.spin { animation: spin 0.8s ease-in-out; }
        .character { cursor: pointer; }
        
        @media (max-width: 768px) {
            .cartoon-login-container { flex-direction: column; }
            .cartoon-area { padding-bottom: 15%; }
            .characters-container { width: 380px; height: 280px; transform: scale(0.8); }
            .form-box { padding: 32px 24px; }
        }
    </style>
</head>
<body>
    <div class="cartoon-login-container">
        <div class="cartoon-area">
            <div class="characters-container">
                <div class="character character-orange" id="char1">
                    <div class="orange-body">
                        <div class="eyes">
                            <div class="eye"><div class="pupil"></div></div>
                            <div class="eye"><div class="pupil"></div></div>
                        </div>
                        <div class="mouth"></div>
                    </div>
                </div>
                
                <div class="character character-purple" id="char2">
                    <div class="purple-body">
                        <div class="eyes">
                            <div class="eye"><div class="pupil"></div></div>
                            <div class="eye"><div class="pupil"></div></div>
                        </div>
                        <div class="mouth"></div>
                    </div>
                </div>
                
                <div class="character character-black" id="char3">
                    <div class="black-body">
                        <div class="eyes">
                            <div class="eye"><div class="pupil"></div></div>
                            <div class="eye"><div class="pupil"></div></div>
                        </div>
                        <div class="mouth"></div>
                    </div>
                </div>
                
                <div class="character character-yellow" id="char4">
                    <div class="yellow-body">
                        <div class="eyes">
                            <div class="eye"><div class="pupil"></div></div>
                            <div class="eye"><div class="pupil"></div></div>
                        </div>
                        <div class="mouth"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-area">
            <div class="form-box">
                <div class="system-title">图书馆管理系统</div>
                <h2>欢迎回来！</h2>
                <p class="subtitle">请输入您的账号信息</p>
                
                <form id="loginForm">
                    <div class="input-group">
                        <label for="username">账号</label>
                        <div class="input-wrapper">
                            <input type="text" id="username" name="username" placeholder="请输入账号" required>
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <label for="password">密码</label>
                        <div class="input-wrapper">
                            <input type="password" id="password" name="password" placeholder="请输入密码" required>
                            <button type="button" class="password-toggle" id="passwordToggle" aria-label="切换密码可见性">
                                <span>👁</span>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" id="remember" name="remember">
                            <span>记住我</span>
                        </label>
                        <a href="#" class="forgot-password" onclick="showForgotPasswordModal()">忘记密码？</a>
                    </div>
                    
                    <button type="submit" class="login-btn">登录</button>
                    
                    <div class="register-link">
                        <span>还没有账号？</span>
                        <a href="#" onclick="showRegisterModal()">立即注册</a>
                    </div>
                    
                    <p id="error-message" class="error-message"></p>
                </form>
                
                <div class="footer-text">
                    <span>📚 读者账号: <?php echo $readerAccount; ?></span>
                    <span>🔒 管理员账号: <?php echo $adminAccount; ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal-overlay" id="forgotPasswordModal">
        <div class="modal">
            <span class="close-btn" onclick="closeForgotPasswordModal()">&times;</span>
            <h3>找回密码</h3>
            <div class="form-group">
                <label>账号</label>
                <input type="text" id="forgot-username" placeholder="请输入账号">
            </div>
            <div class="form-group">
                <label>邮箱</label>
                <input type="email" id="forgot-email" placeholder="请输入邮箱">
            </div>
            <div class="modal-buttons">
                <button class="cancel" onclick="closeForgotPasswordModal()">取消</button>
                <button class="submit" onclick="submitForgotPassword()">提交</button>
            </div>
        </div>
    </div>
    
    <div class="modal-overlay" id="registerModal">
        <div class="modal">
            <span class="close-btn" onclick="closeRegisterModal()">&times;</span>
            <h3>注册账号</h3>
            <form id="registerForm">
                <div class="form-group">
                    <label>用户名</label>
                    <input type="text" id="reg-username" placeholder="请输入用户名">
                </div>
                <div class="form-group">
                    <label>密码</label>
                    <input type="password" id="reg-password" placeholder="请输入密码">
                </div>
                <div class="form-group">
                    <label>确认密码</label>
                    <input type="password" id="reg-confirm-password" placeholder="请再次输入密码">
                </div>
                <div class="form-group">
                    <label>手机号</label>
                    <input type="tel" id="reg-phone" placeholder="请输入手机号">
                </div>
                <p id="register-error-message" class="error-message"></p>
                <div class="modal-buttons">
                    <button type="button" class="cancel" onclick="closeRegisterModal()">取消</button>
                    <button type="submit" class="submit">注册</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        const characters = document.querySelectorAll('.character');
        const eyes = document.querySelectorAll('.eye');
        const pupils = document.querySelectorAll('.pupil');
        let isPasswordVisible = false;
        
        document.addEventListener('mousemove', function(e) {
            const mouseX = e.clientX;
            const mouseY = e.clientY;
            const windowWidth = window.innerWidth;
            const windowHeight = window.innerHeight;
            
            const centerX = mouseX / windowWidth - 0.5;
            const centerY = mouseY / windowHeight - 0.5;
            
            eyes.forEach(function(eye) {
                const eyeRect = eye.getBoundingClientRect();
                const eyeWidth = eyeRect.width;
                const eyeHeight = eyeRect.height;
                const eyeCenterX = eyeRect.left + eyeWidth / 2;
                const eyeCenterY = eyeRect.top + eyeHeight / 2;
                
                const pupil = eye.querySelector('.pupil');
                if (!pupil) return;
                
                const pupilRect = pupil.getBoundingClientRect();
                const pupilWidth = pupilRect.width;
                const pupilHeight = pupilRect.height;
                
                const maxMoveX = (eyeWidth - pupilWidth) / 2;
                const maxMoveY = (eyeHeight - pupilHeight) / 2;
                
                const deltaX = mouseX - eyeCenterX;
                const deltaY = mouseY - eyeCenterY;
                
                const distance = Math.sqrt(deltaX * deltaX + deltaY * deltaY);
                
                let offsetX, offsetY;
                if (distance > 0) {
                    offsetX = (deltaX / distance) * maxMoveX;
                    offsetY = (deltaY / distance) * maxMoveY;
                } else {
                    offsetX = 0;
                    offsetY = 0;
                }
                
                offsetX = Math.max(-maxMoveX, Math.min(maxMoveX, offsetX));
                offsetY = Math.max(-maxMoveY, Math.min(maxMoveY, offsetY));
                
                pupil.style.transform = 'translate(calc(-50% + ' + offsetX + 'px), calc(-50% + ' + offsetY + 'px))';
            });
            
            characters.forEach(function(char) {
                const rotateX = -centerY * 15;
                const rotateY = centerX * 15;
                const bodyOffsetX = centerX * 8;
                const bodyOffsetY = centerY * 5;
                const bodyRotateZ = centerX * 3;
                
                char.style.transform = 'perspective(1000px) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg) rotateZ(' + bodyRotateZ + 'deg) translate(' + bodyOffsetX + 'px, ' + bodyOffsetY + 'px)';
            });
        });
        
        characters.forEach(function(char) {
            char.addEventListener('click', function() {
                char.classList.remove('wiggle', 'jump', 'spin', 'bounce', 'shake');
                
                void char.offsetWidth;
                
                if (char.classList.contains('character-orange')) {
                    char.classList.add('jump');
                } else if (char.classList.contains('character-purple')) {
                    char.classList.add('wiggle');
                } else if (char.classList.contains('character-black')) {
                    char.classList.add('spin');
                } else if (char.classList.contains('character-yellow')) {
                    char.classList.add('bounce');
                }
                
                setTimeout(function() {
                    char.classList.remove('jump', 'wiggle', 'spin', 'bounce');
                }, 1000);
            });
        });
        
        document.getElementById('username').addEventListener('focus', function() {
            characters.forEach((char) => {
                char.classList.add('curious');
                char.classList.add('surprised');
                
                if (char.classList.contains('character-purple')) {
                    char.style.transform = 'perspective(1000px) rotateY(55deg) translateX(-25px) rotateZ(-8deg)';
                } else if (char.classList.contains('character-black')) {
                    char.style.transform = 'perspective(1000px) rotateY(45deg) translateX(-20px) rotateZ(-6deg)';
                } else if (char.classList.contains('character-orange')) {
                    char.style.transform = 'perspective(1000px) rotateY(40deg) translateX(-18px) rotateZ(-5deg)';
                } else {
                    char.style.transform = 'perspective(1000px) rotateY(35deg) translateX(-15px) rotateZ(-4deg)';
                }
            });
        });
        
        document.getElementById('username').addEventListener('blur', function() {
            characters.forEach(char => {
                char.classList.remove('curious');
                char.classList.remove('surprised');
                char.style.transform = '';
            });
        });
        
        document.getElementById('password').addEventListener('focus', function() {
            characters.forEach((char) => {
                char.classList.add('curious');
                
                if (char.classList.contains('character-purple')) {
                    char.style.transform = 'perspective(1000px) rotateX(-25deg) translateY(-40px) translateX(10px)';
                } else if (char.classList.contains('character-black')) {
                    char.style.transform = 'perspective(1000px) rotateX(-20deg) translateY(-35px) translateX(8px)';
                } else if (char.classList.contains('character-orange')) {
                    char.style.transform = 'perspective(1000px) rotateX(-18deg) translateY(-30px) translateX(6px)';
                } else {
                    char.style.transform = 'perspective(1000px) rotateX(-15deg) translateY(-25px) translateX(5px)';
                }
            });
        });
        
        document.getElementById('password').addEventListener('blur', function() {
            characters.forEach(char => {
                char.classList.remove('curious');
                char.style.transform = '';
            });
            if (!isPasswordVisible) {
                eyes.forEach(eye => {
                    eye.classList.remove('closed');
                    eye.classList.remove('squinted');
                });
            }
        });
        
        document.getElementById('passwordToggle').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                this.innerHTML = '🙈';
                
                const orangeEyes = document.querySelectorAll('.character-orange .eye');
                const otherEyes = document.querySelectorAll('.character:not(.character-orange) .eye');
                
                orangeEyes[0].classList.remove('closed');
                orangeEyes[0].classList.add('squinted');
                orangeEyes[1].classList.add('closed');
                
                otherEyes.forEach(eye => {
                    eye.classList.add('closed');
                    if (eye.parentElement.parentElement.classList.contains('black-body')) {
                        eye.style.borderTopColor = '#fff';
                    }
                });
                
                const orangeChar = document.querySelector('.character-orange');
                orangeChar.style.transform = 'perspective(1000px) rotateX(-10deg) translateY(-15px) rotateY(10deg)';
                
                isPasswordVisible = true;
            } else {
                passwordInput.type = 'password';
                this.innerHTML = '👁';
                
                eyes.forEach(eye => {
                    eye.classList.remove('closed');
                    eye.classList.remove('squinted');
                    eye.style.borderTopColor = '';
                });
                
                const orangeChar = document.querySelector('.character-orange');
                orangeChar.style.transform = '';
                
                isPasswordVisible = false;
            }
        });
        
        function showLoginFail() {
            characters.forEach(char => {
                char.classList.add('sad');
                char.classList.add('shake');
                char.style.transform = 'translateY(-10px)';
            });
            
            eyes.forEach(eye => {
                eye.classList.add('squinted');
                eye.style.height = '4px';
            });
            
            setTimeout(function() {
                characters.forEach(char => {
                    char.classList.remove('sad');
                    char.classList.remove('shake');
                    char.style.transform = '';
                });
                eyes.forEach(eye => {
                    eye.classList.remove('squinted');
                    eye.style.height = '';
                });
            }, 2000);
        }
        
        function showLoginSuccess() {
            characters.forEach(function(char, index) {
                setTimeout(function() {
                    char.classList.add('happy');
                    char.classList.add('bounce');
                    char.style.transform = 'scale(1.1)';
                }, index * 60);
            });
            
            eyes.forEach(eye => {
                eye.style.borderRadius = '50% 50% 0 0';
                eye.style.height = '12px';
            });
        }
        
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const errorDiv = document.getElementById('error-message');
            
            errorDiv.textContent = '';
            
            if (username.trim() === '') {
                errorDiv.textContent = '请输入账号';
                return;
            }
            
            if (password.length < 6) {
                errorDiv.textContent = '密码长度不少于6位';
                return;
            }
            
            const formData = new FormData();
            formData.append('username', username);
            formData.append('password', password);
            formData.append('remember', document.getElementById('remember').checked ? 'on' : 'off');
            
            fetch('cartoon_login.php', {
                method: 'POST',
                body: formData
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    showLoginSuccess();
                    setTimeout(function() {
                        window.location.href = data.redirect;
                    }, 800);
                } else {
                    errorDiv.textContent = data.message;
                    showLoginFail();
                }
            })
            .catch(function(error) {
                errorDiv.textContent = '网络请求失败，请稍后重试';
                showLoginFail();
            });
        });
        
        function getCookie(name) {
            const value = '; ' + document.cookie;
            const parts = value.split('; ' + name + '=');
            if (parts.length === 2) return parts.pop().split(';').shift();
            return '';
        }
        
        const rememberedUsername = getCookie('remember_username');
        if (rememberedUsername) {
            document.getElementById('username').value = rememberedUsername;
            document.getElementById('remember').checked = true;
        }
        
        function showForgotPasswordModal() {
            document.getElementById('forgotPasswordModal').classList.add('active');
        }
        
        function closeForgotPasswordModal() {
            document.getElementById('forgotPasswordModal').classList.remove('active');
        }
        
        function submitForgotPassword() {
            const username = document.getElementById('forgot-username').value;
            const email = document.getElementById('forgot-email').value;
            
            if (!username || !email) {
                alert('请填写完整信息');
                return;
            }
            
            alert('密码重置链接已发送至您的邮箱，请查收');
            closeForgotPasswordModal();
        }
        
        function showRegisterModal() {
            document.getElementById('registerModal').classList.add('active');
        }
        
        function closeRegisterModal() {
            document.getElementById('registerModal').classList.remove('active');
            document.getElementById('registerForm').reset();
            document.getElementById('register-error-message').textContent = '';
        }
        
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('reg-username').value;
            const password = document.getElementById('reg-password').value;
            const confirmPassword = document.getElementById('reg-confirm-password').value;
            const phone = document.getElementById('reg-phone').value;
            const errorDiv = document.getElementById('register-error-message');
            
            errorDiv.textContent = '';
            
            if (username.trim() === '') {
                errorDiv.textContent = '请输入用户名';
                return;
            }
            
            if (username.length < 3) {
                errorDiv.textContent = '用户名至少3个字符';
                return;
            }
            
            if (password.length < 6) {
                errorDiv.textContent = '密码至少6位';
                return;
            }
            
            if (confirmPassword !== password) {
                errorDiv.textContent = '两次密码不一致';
                return;
            }
            
            const phoneRegex = /^1[3-9]\d{9}$/;
            if (!phoneRegex.test(phone)) {
                errorDiv.textContent = '请输入正确的手机号';
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'register');
            formData.append('username', username);
            formData.append('password', password);
            formData.append('confirm_password', confirmPassword);
            formData.append('phone', phone);
            
            fetch('cartoon_login.php', {
                method: 'POST',
                body: formData
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    errorDiv.textContent = data.message;
                    errorDiv.style.color = '#43a047';
                    showLoginSuccess();
                    setTimeout(function() {
                        closeRegisterModal();
                    }, 1500);
                } else {
                    errorDiv.textContent = data.message;
                    showLoginFail();
                }
            })
            .catch(function(error) {
                errorDiv.textContent = '网络请求失败，请稍后重试';
            });
        });
        
        document.getElementById('forgotPasswordModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeForgotPasswordModal();
            }
        });
        
        document.getElementById('registerModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeRegisterModal();
            }
        });
    </script>
</body>
</html>