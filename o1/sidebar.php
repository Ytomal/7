<?php
// مكون السايد بار - يمكن استخدامه في جميع الصفحات
// الاستخدام: include 'sidebar.php';

$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">
    <h3>📋 القائمة الرئيسية</h3>
    <ul>
        <li>
            <a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                <span class="icon">🏠</span>
                <span>الصفحة الرئيسية</span>
            </a>
        </li>
        <li>
            <a href="invoices.php" class="<?php echo $current_page == 'invoices.php' ? 'active' : ''; ?>">
                <span class="icon">💰</span>
                <span>الفواتير</span>
            </a>
        </li>
        <li>
            <a href="payments.php" class="<?php echo $current_page == 'payments.php' ? 'active' : ''; ?>">
                <span class="icon">💵</span>
                <span>الدفعات</span>
            </a>
        </li>
        <li>
            <a href="statistics.php" class="<?php echo $current_page == 'statistics.php' ? 'active' : ''; ?>">
                <span class="icon">📊</span>
                <span>الإحصائيات</span>
            </a>
        </li>
        <li>
            <a href="notifications.php" class="<?php echo $current_page == 'notifications.php' ? 'active' : ''; ?>">
                <span class="icon">🔔</span>
                <span>الإشعارات</span>
                <?php
                // عرض عدد الإشعارات غير المقروءة
                if (isset($_SESSION['user_id'])) {
                    $user_id = $_SESSION['user_id'];
                    $unread = $conn->query("SELECT COUNT(*) as count FROM notifications WHERE user_id = $user_id AND is_read = FALSE")->fetch_assoc()['count'];
                    if ($unread > 0) {
                        echo "<span class='badge badge-danger' style='margin-right: 5px;'>$unread</span>";
                    }
                }
                ?>
            </a>
        </li>
    </ul>

    <h3 style="margin-top: 30px;">⚙️ الإدارة</h3>
    <ul>
        <li>
            <a href="cron_notifications.php?manual=1" target="_blank">
                <span class="icon">🔄</span>
                <span>تحديث الإشعارات</span>
            </a>
        </li>
        <li>
            <a href="export_pdf.php">
                <span class="icon">📄</span>
                <span>تصدير التقارير</span>
            </a>
        </li>
    </ul>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
    <h3 style="margin-top: 30px;">👥 المستخدمين</h3>
    <ul>
        <li>
            <a href="users.php">
                <span class="icon">👤</span>
                <span>إدارة المستخدمين</span>
            </a>
        </li>
        <li>
            <a href="activity_log.php">
                <span class="icon">📝</span>
                <span>سجل الأنشطة</span>
            </a>
        </li>
    </ul>
    <?php endif; ?>

    <!-- معلومات سريعة -->
    <div style="margin-top: 30px; padding: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; color: white;">
        <h4 style="margin: 0 0 10px 0; font-size: 0.9em;">📊 إحصائيات سريعة</h4>
        <?php
        $quick_stats = [
            'customers' => $conn->query("SELECT COUNT(*) as count FROM customers")->fetch_assoc()['count'],
            'invoices' => $conn->query("SELECT COUNT(*) as count FROM invoices WHERE status != 'paid'")->fetch_assoc()['count'],
            'unpaid' => $conn->query("SELECT IFNULL(SUM(remaining_amount), 0) as total FROM invoices WHERE status != 'paid'")->fetch_assoc()['total']
        ];
        ?>
        <p style="margin: 5px 0; font-size: 0.85em;">عملاء: <strong><?php echo $quick_stats['customers']; ?></strong></p>
        <p style="margin: 5px 0; font-size: 0.85em;">فواتير معلقة: <strong><?php echo $quick_stats['invoices']; ?></strong></p>
        <p style="margin: 5px 0; font-size: 0.85em;">مستحقات: <strong><?php echo number_format($quick_stats['unpaid'], 0); ?> ريال</strong></p>
    </div>
</aside>