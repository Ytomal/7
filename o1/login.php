<?php
session_start();

// إذا كان مسجل دخول، انتقل للرئيسية
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once 'config.php';

$error_message = '';

// معالجة تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // تنظيف المدخلات
    $username = stripslashes($username);
    $username = htmlspecialchars($username);
    
    // استخدام Prepared Statements
    $sql = "SELECT id, username, password, full_name, role, status FROM users WHERE username = ? AND status = 'active'";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // تحقق من كلمة المرور
            if (password_verify($password, $user['password'])) {
                // تسجيل الدخول ناجح
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['last_activity'] = time();
                
                // تحديث آخر تسجيل دخول
                $update_sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("i", $user['id']);
                $update_stmt->execute();
                $update_stmt->close();
                
                header("Location: index.php");
                exit();
            } else {
                $error_message = "⚠️ كلمة المرور غير صحيحة";
            }
        } else {
            $error_message = "⚠️ اسم المستخدم غير موجود";
        }
        $stmt->close();
    } else {
        $error_message = "❌ خطأ في النظام، يرجى المحاولة لاحقاً";
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام إدارة العملاء</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .login-box {
            background: white;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 450px;
            width: 100%;
            animation: slideUp 0.5s ease;
        }
        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .login-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-logo h1 {
            color: #667eea;
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        .login-form input {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 1em;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        .login-form input:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .login-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        .alert-danger {
            background: #ffe6e6;
            color: #d63031;
            border: 1px solid #ff7675;
        }
        .user-guide {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-logo">
                <h1>🚗</h1>
                <h1>نظام إدارة العملاء</h1>
                <p>الإطارات والبطاريات</p>
            </div>

            <?php if ($error_message): ?>
                <div class="alert alert-danger">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="login-form">
                <input type="text" name="username" placeholder="اسم المستخدم" required autofocus>
                <input type="password" name="password" placeholder="كلمة المرور" required>
                <button type="submit" name="login" class="login-btn">
                    🔐 تسجيل الدخول
                </button>
            </form>

            <div class="user-guide">
                <strong>بيانات التسجيل الافتراضية:</strong><br>
                • admin / admin123 (مدير النظام)<br>
                • manager / manager123 (مدير المبيعات)<br>
                • employee / employee123 (موظف مبيعات)
            </div>

            <div style="text-align: center; margin-top: 30px; color: #999; font-size: 0.9em;">
                <p>&copy; 2025 جميع الحقوق محفوظة</p>
            </div>
        </div>
    </div>
</body>
</html>