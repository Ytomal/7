<?php
require_once 'config.php';

$customer_id = isset($_GET['customer_id']) ? intval($_GET['customer_id']) : 0;

// جلب بيانات العميل
$customer = $conn->query("SELECT * FROM customers WHERE id = $customer_id")->fetch_assoc();
if (!$customer) {
    header("Location: index.php");
    exit();
}

// معالجة الإضافة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_detail'])) {
    $detail_type = clean_input($_POST['detail_type']);
    $detail_value = clean_input($_POST['detail_value']);
    
    $insert_sql = "INSERT INTO customer_details (customer_id, detail_type, detail_value) 
                   VALUES ($customer_id, '$detail_type', '$detail_value')";
    
    if ($conn->query($insert_sql)) {
        $success_message = "تم إضافة المعلومة بنجاح!";
    }
}

// معالجة التعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_detail'])) {
    $detail_id = intval($_POST['detail_id']);
    $detail_type = clean_input($_POST['detail_type']);
    $detail_value = clean_input($_POST['detail_value']);
    
    $update_sql = "UPDATE customer_details SET 
                   detail_type = '$detail_type',
                   detail_value = '$detail_value'
                   WHERE id = $detail_id AND customer_id = $customer_id";
    
    if ($conn->query($update_sql)) {
        $success_message = "تم تحديث المعلومة بنجاح!";
    }
}

// معالجة الحذف
if (isset($_GET['delete'])) {
    $detail_id = intval($_GET['delete']);
    $conn->query("DELETE FROM customer_details WHERE id = $detail_id AND customer_id = $customer_id");
    header("Location: customer_info.php?customer_id=$customer_id");
    exit();
}

// جلب المعلومات التفصيلية
$details_sql = "SELECT * FROM customer_details WHERE customer_id = $customer_id ORDER BY detail_type, created_at DESC";
$details = $conn->query($details_sql);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المعلومات التفصيلية - <?php echo htmlspecialchars($customer['company_name']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>ℹ️ المعلومات التفصيلية</h1>
            <p><?php echo htmlspecialchars($customer['company_name']); ?> - <?php echo htmlspecialchars($customer['owner_name']); ?></p>
        </header>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <div class="card">
            <a href="customer_details.php?id=<?php echo $customer_id; ?>" class="btn btn-info">⬅️ العودة لتفاصيل العميل</a>
            <button class="btn btn-primary" onclick="document.getElementById('addModal').style.display='block'">
                ➕ إضافة معلومة جديدة
            </button>
        </div>

        <div class="card">
            <h2>جميع المعلومات التفصيلية</h2>
            <p style="color: #666; margin-bottom: 20px;">معلومات إضافية عن العميل يمكن استخدامها للمتابعة والتواصل</p>
            
            <?php
            // تجميع المعلومات حسب النوع
            $grouped_details = [];
            $details->data_seek(0);
            while($detail = $details->fetch_assoc()) {
                $grouped_details[$detail['detail_type']][] = $detail;
            }
            ?>

            <?php if (!empty($grouped_details)): ?>
                <?php foreach($grouped_details as $type => $items): ?>
                    <div style="margin-bottom: 30px; padding: 20px; background-color: #f8f9fa; border-radius: 10px;">
                        <h3 style="color: #667eea; margin-bottom: 15px;">
                            <?php 
                            $icons = [
                                'معلومات الاتصال' => '📞',
                                'معلومات مالية' => '💰',
                                'تفضيلات العميل' => '⭐',
                                'معلومات فنية' => '🔧',
                                'ملاحظات خاصة' => '📝',
                                'أخرى' => 'ℹ️'
                            ];
                            echo ($icons[$type] ?? 'ℹ️') . ' ' . htmlspecialchars($type);
                            ?>
                        </h3>
                        
                        <?php foreach($items as $item): ?>
                            <div style="background: white; padding: 15px; margin-bottom: 10px; border-radius: 8px; border-right: 4px solid #667eea;">
                                <div style="display: flex; justify-content: space-between; align-items: start;">
                                    <div style="flex: 1;">
                                        <p style="margin: 0; color: #333; line-height: 1.6;">
                                            <?php echo nl2br(htmlspecialchars($item['detail_value'])); ?>
                                        </p>
                                        <small style="color: #999; display: block; margin-top: 5px;">
                                            تم الإضافة: <?php echo date('Y-m-d', strtotime($item['created_at'])); ?>
                                        </small>
                                    </div>
                                    <div style="margin-right: 15px;">
                                        <button class="btn btn-warning btn-sm" onclick="editDetail(<?php echo htmlspecialchars(json_encode($item)); ?>)" style="margin-bottom: 5px;">✏️</button>
                                        <a href="?customer_id=<?php echo $customer_id; ?>&delete=<?php echo $item['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟')">🗑️</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info">لا توجد معلومات تفصيلية مسجلة لهذا العميل</div>
            <?php endif; ?>
        </div>

        <div class="card">
            <h2>💡 أمثلة على المعلومات التفصيلية</h2>
            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                    <h4 style="color: #667eea;">📞 معلومات الاتصال</h4>
                    <ul style="font-size: 0.9em; color: #666;">
                        <li>أرقام هواتف بديلة</li>
                        <li>حسابات التواصل الاجتماعي</li>
                        <li>مواعيد التواصل المفضلة</li>
                    </ul>
                </div>
                
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                    <h4 style="color: #667eea;">💰 معلومات مالية</h4>
                    <ul style="font-size: 0.9em; color: #666;">
                        <li>حد الائتمان</li>
                        <li>شروط الدفع الخاصة</li>
                        <li>الخصومات المتفق عليها</li>
                    </ul>
                </div>
                
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                    <h4 style="color: #667eea;">⭐ تفضيلات العميل</h4>
                    <ul style="font-size: 0.9em; color: #666;">
                        <li>الماركات المفضلة</li>
                        <li>أوقات التسليم المناسبة</li>
                        <li>طرق التواصل المفضلة</li>
                    </ul>
                </div>
                
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                    <h4 style="color: #667eea;">🔧 معلومات فنية</h4>
                    <ul style="font-size: 0.9em; color: #666;">
                        <li>أنواع السيارات</li>
                        <li>المواصفات الخاصة</li>
                        <li>متطلبات فنية محددة</li>
                    </ul>
                </div>
            </div>
        </div>

        <footer>
            <p>&copy; 2025 نظام إدارة العملاء - جميع الحقوق محفوظة</p>
        </footer>
    </div>

    <!-- مودال إضافة معلومة -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
            <h2>إضافة معلومة جديدة</h2>
            <form method="POST">
                <div class="form-group">
                    <label>نوع المعلومة *</label>
                    <select name="detail_type" class="form-control" required>
                        <option value="">اختر النوع</option>
                        <option value="معلومات الاتصال">📞 معلومات الاتصال</option>
                        <option value="معلومات مالية">💰 معلومات مالية</option>
                        <option value="تفضيلات العميل">⭐ تفضيلات العميل</option>
                        <option value="معلومات فنية">🔧 معلومات فنية</option>
                        <option value="ملاحظات خاصة">📝 ملاحظات خاصة</option>
                        <option value="أخرى">ℹ️ أخرى</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>المعلومة *</label>
                    <textarea name="detail_value" class="form-control" rows="4" required placeholder="اكتب المعلومة هنا..."></textarea>
                </div>
                
                <button type="submit" name="add_detail" class="btn btn-primary">حفظ</button>
                <button type="button" class="btn btn-danger" onclick="document.getElementById('addModal').style.display='none'">إلغاء</button>
            </form>
        </div>
    </div>

    <!-- مودال تعديل معلومة -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
            <h2>تعديل المعلومة</h2>
            <form method="POST">
                <input type="hidden" name="detail_id" id="edit_detail_id">
                
                <div class="form-group">
                    <label>نوع المعلومة *</label>
                    <select name="detail_type" id="edit_detail_type" class="form-control" required>
                        <option value="معلومات الاتصال">📞 معلومات الاتصال</option>
                        <option value="معلومات مالية">💰 معلومات مالية</option>
                        <option value="تفضيلات العميل">⭐ تفضيلات العميل</option>
                        <option value="معلومات فنية">🔧 معلومات فنية</option>
                        <option value="ملاحظات خاصة">📝 ملاحظات خاصة</option>
                        <option value="أخرى">ℹ️ أخرى</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>المعلومة *</label>
                    <textarea name="detail_value" id="edit_detail_value" class="form-control" rows="4" required></textarea>
                </div>
                
                <button type="submit" name="edit_detail" class="btn btn-primary">تحديث</button>
                <button type="button" class="btn btn-danger" onclick="document.getElementById('editModal').style.display='none'">إلغاء</button>
            </form>
        </div>
    </div>

    <script>
        function editDetail(detail) {
            document.getElementById('edit_detail_id').value = detail.id;
            document.getElementById('edit_detail_type').value = detail.detail_type;
            document.getElementById('edit_detail_value').value = detail.detail_value;
            document.getElementById('editModal').style.display = 'block';
        }

        window.onclick = function(event) {
            let addModal = document.getElementById('addModal');
            let editModal = document.getElementById('editModal');
            if (event.target == addModal) {
                addModal.style.display = "none";
            }
            if (event.target == editModal) {
                editModal.style.display = "none";
            }
        }
    </script>
</body>
</html>