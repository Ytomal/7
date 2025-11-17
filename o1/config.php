<?php
// بدء الجلسة إذا لم تكن مفعلة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==========================================
// إعدادات قاعدة البيانات
// ==========================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'customers_management');

// إنشاء الاتصال
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// تعيين الترميز
$conn->set_charset("utf8mb4");

// ==========================================
// دالة تأمين البيانات
// ==========================================
function clean_input($data) {
    global $conn;
    
    if (is_array($data)) {
        return array_map('clean_input', $data);
    }
    
    if (!is_string($data)) {
        return $data;
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $conn->real_escape_string($data);
}

// ==========================================
// دالة عرض الرسائل
// ==========================================
function show_message($message, $type = 'success') {
    $class = $type === 'success' ? 'alert-success' : 'alert-danger';
    return "<div class='alert {$class}'>{$message}</div>";
}

// ==========================================
// دالة تسجيل نشاط المستخدم
// ==========================================
function log_activity($action, $details = '') {
    global $conn;
    
    if (isset($_SESSION['user_id'])) {
        $user_id = intval($_SESSION['user_id']);
        $action = $conn->real_escape_string($action);
        $details = $conn->real_escape_string($details);
        $ip_address = $_SERVER['REMOTE_ADDR'];
        
        $sql = "INSERT INTO activity_log (user_id, action, details, ip_address) 
                VALUES ($user_id, '$action', '$details', '$ip_address')";
        $conn->query($sql);
    }
}

// ==========================================
// دالة عرض شريط المستخدم
// ==========================================
function display_user_bar() {
    if (!isset($_SESSION['user_id'])) {
        return;
    }
    
    $name = isset($_SESSION['full_name']) ? htmlspecialchars($_SESSION['full_name']) : 'مستخدم';
    
    $role_names = [
        'admin' => 'مدير النظام',
        'manager' => 'مدير',
        'employee' => 'موظف'
    ];
    
    $role = isset($_SESSION['role']) ? ($role_names[$_SESSION['role']] ?? 'مستخدم') : 'مستخدم';
    
    echo '
    <div class="user-bar">
        <div>
            <strong style="color: #667eea;">👤 ' . $name . '</strong>
            <span style="color: #999; margin-right: 10px;">(' . $role . ')</span>
        </div>
        <div>
            <a href="notifications.php" class="btn btn-info btn-sm">🔔 الإشعارات</a>
            <a href="logout.php" class="btn btn-danger btn-sm">🚪 تسجيل الخروج</a>
        </div>
    </div>
    ';
}
?>