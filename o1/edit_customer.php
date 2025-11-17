<?php
require_once 'config.php';

$customer_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// جلب بيانات العميل
$sql = "SELECT * FROM customers WHERE id = $customer_id";
$customer = $conn->query($sql)->fetch_assoc();

if (!$customer) {
    header("Location: index.php");
    exit();
}

// معالجة التعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_customer'])) {
    $company_name = clean_input($_POST['company_name']);
    $owner_name = clean_input($_POST['owner_name']);
    $responsible_person = clean_input($_POST['responsible_person']);
    $phone = clean_input($_POST['phone']);
    $email = clean_input($_POST['email']);
    $address = clean_input($_POST['address']);
    $start_date = clean_input($_POST['start_date']);
    $status = clean_input($_POST['status']);
    $notes = clean_input($_POST['notes']);
    
    $update_sql = "UPDATE customers SET 
                   company_name = '$company_name',
                   owner_name = '$owner_name',
                   responsible_person = '$responsible_person',
                   phone = '$phone',
                   email = '$email',
                   address = '$address',
                   start_date = '$start_date',
                   status = '$status',
                   notes = '$notes'
                   WHERE id = $customer_id";
    
    if ($conn->query($update_sql)) {
        $success_message = "تم تحديث البيانات بنجاح!";
        // إعادة جلب البيانات المحدثة
        $customer = $conn->query("SELECT * FROM customers WHERE id = $customer_id")->fetch_assoc();
    } else {
        $error_message = "حدث خطأ أثناء التحديث: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل بيانات العميل - <?php echo htmlspecialchars($customer['company_name']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>✏️ تعديل بيانات العميل</h1>
            <p><?php echo htmlspecialchars($customer['company_name']); ?></p>
        </header>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="card">
            <a href="customer_details.php?id=<?php echo $customer_id; ?>" class="btn btn-info">⬅️ العودة لتفاصيل العميل</a>
            <a href="index.php" class="btn btn-warning">🏠 الصفحة الرئيسية</a>
        </div>

        <div class="card">
            <h2>تعديل المعلومات</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label>اسم الشركة *</label>
                    <input type="text" name="company_name" class="form-control" value="<?php echo htmlspecialchars($customer['company_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>اسم المالك *</label>
                    <input type="text" name="owner_name" class="form-control" value="<?php echo htmlspecialchars($customer['owner_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>الشخص المسؤول</label>
                    <input type="text" name="responsible_person" class="form-control" value="<?php echo htmlspecialchars($customer['responsible_person']); ?>">
                </div>
                
                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($customer['phone']); ?>">
                </div>
                
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($customer['email']); ?>">
                </div>
                
                <div class="form-group">
                    <label>العنوان</label>
                    <textarea name="address" class="form-control" rows="3"><?php echo htmlspecialchars($customer['address']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>تاريخ بداية التعامل</label>
                    <input type="date" name="start_date" class="form-control" value="<?php echo $customer['start_date']; ?>">
                </div>
                
                <div class="form-group">
                    <label>الحالة</label>
                    <select name="status" class="form-control">
                        <option value="active" <?php echo $customer['status'] == 'active' ? 'selected' : ''; ?>>نشط</option>
                        <option value="inactive" <?php echo $customer['status'] == 'inactive' ? 'selected' : ''; ?>>غير نشط</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>ملاحظات</label>
                    <textarea name="notes" class="form-control" rows="4"><?php echo htmlspecialchars($customer['notes']); ?></textarea>
                </div>
                
                <button type="submit" name="update_customer" class="btn btn-primary">💾 حفظ التعديلات</button>
                <a href="customer_details.php?id=<?php echo $customer_id; ?>" class="btn btn-danger">❌ إلغاء</a>
            </form>
        </div>

        <footer>
            <p>&copy; 2025 نظام إدارة العملاء - جميع الحقوق محفوظة</p>
        </footer>
    </div>
</body>
</html>