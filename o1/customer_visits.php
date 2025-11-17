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
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_visit'])) {
    $visit_date = clean_input($_POST['visit_date']);
    $visit_time = clean_input($_POST['visit_time']);
    $visit_type = clean_input($_POST['visit_type']);
    $notes = clean_input($_POST['notes']);
    $report = clean_input($_POST['report']);
    $created_by = clean_input($_POST['created_by']);
    
    $insert_sql = "INSERT INTO visits (customer_id, visit_date, visit_time, visit_type, notes, report, created_by) 
                   VALUES ($customer_id, '$visit_date', '$visit_time', '$visit_type', '$notes', '$report', '$created_by')";
    
    if ($conn->query($insert_sql)) {
        $success_message = "تم إضافة الزيارة بنجاح!";
    }
}

// معالجة التعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_visit'])) {
    $visit_id = intval($_POST['visit_id']);
    $visit_date = clean_input($_POST['visit_date']);
    $visit_time = clean_input($_POST['visit_time']);
    $visit_type = clean_input($_POST['visit_type']);
    $notes = clean_input($_POST['notes']);
    $report = clean_input($_POST['report']);
    $created_by = clean_input($_POST['created_by']);
    
    $update_sql = "UPDATE visits SET 
                   visit_date = '$visit_date',
                   visit_time = '$visit_time',
                   visit_type = '$visit_type',
                   notes = '$notes',
                   report = '$report',
                   created_by = '$created_by'
                   WHERE id = $visit_id AND customer_id = $customer_id";
    
    if ($conn->query($update_sql)) {
        $success_message = "تم تحديث الزيارة بنجاح!";
    }
}

// معالجة الحذف
if (isset($_GET['delete'])) {
    $visit_id = intval($_GET['delete']);
    $conn->query("DELETE FROM visits WHERE id = $visit_id AND customer_id = $customer_id");
    header("Location: customer_visits.php?customer_id=$customer_id");
    exit();
}

// جلب الزيارات
$visits_sql = "SELECT * FROM visits WHERE customer_id = $customer_id ORDER BY visit_date DESC, visit_time DESC";
$visits = $conn->query($visits_sql);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الزيارات - <?php echo htmlspecialchars($customer['company_name']); ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .report-preview {
            max-width: 300px;
            max-height: 50px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .report-full {
            white-space: pre-wrap;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🚶 جدول الزيارات</h1>
            <p><?php echo htmlspecialchars($customer['company_name']); ?> - <?php echo htmlspecialchars($customer['owner_name']); ?></p>
        </header>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <div class="card">
            <a href="customer_details.php?id=<?php echo $customer_id; ?>" class="btn btn-info">⬅️ العودة لتفاصيل العميل</a>
            <button class="btn btn-primary" onclick="document.getElementById('addModal').style.display='block'">
                ➕ إضافة زيارة جديدة
            </button>
        </div>

        <div class="card">
            <h2>قائمة الزيارات</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>التاريخ</th>
                            <th>الوقت</th>
                            <th>نوع الزيارة</th>
                            <th>القائم بالزيارة</th>
                            <th>الملاحظات</th>
                            <th>التقرير</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($visits->num_rows > 0): ?>
                            <?php while($visit = $visits->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $visit['id']; ?></td>
                                    <td><?php echo $visit['visit_date']; ?></td>
                                    <td><?php echo $visit['visit_time']; ?></td>
                                    <td><span class="badge badge-info"><?php echo htmlspecialchars($visit['visit_type']); ?></span></td>
                                    <td><?php echo htmlspecialchars($visit['created_by']); ?></td>
                                    <td class="report-preview"><?php echo htmlspecialchars($visit['notes']); ?></td>
                                    <td>
                                        <?php if ($visit['report']): ?>
                                            <button class="btn btn-info btn-sm" onclick="viewReport(<?php echo $visit['id']; ?>)">📄 عرض التقرير</button>
                                        <?php else: ?>
                                            <span class="badge badge-warning">لا يوجد</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" onclick="editVisit(<?php echo htmlspecialchars(json_encode($visit)); ?>)">✏️ تعديل</button>
                                        <a href="?customer_id=<?php echo $customer_id; ?>&delete=<?php echo $visit['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟')">🗑️ حذف</a>
                                    </td>
                                </tr>
                                <tr id="report_<?php echo $visit['id']; ?>" style="display: none;">
                                    <td colspan="8">
                                        <div class="report-full">
                                            <h3>📋 تقرير الزيارة</h3>
                                            <p><strong>التاريخ:</strong> <?php echo $visit['visit_date']; ?> - <?php echo $visit['visit_time']; ?></p>
                                            <p><strong>نوع الزيارة:</strong> <?php echo htmlspecialchars($visit['visit_type']); ?></p>
                                            <p><strong>القائم بالزيارة:</strong> <?php echo htmlspecialchars($visit['created_by']); ?></p>
                                            <hr>
                                            <p><strong>التقرير:</strong></p>
                                            <p><?php echo nl2br(htmlspecialchars($visit['report'])); ?></p>
                                            <?php if ($visit['notes']): ?>
                                                <hr>
                                                <p><strong>ملاحظات إضافية:</strong></p>
                                                <p><?php echo nl2br(htmlspecialchars($visit['notes'])); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center;">لا توجد زيارات</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <footer>
            <p>&copy; 2025 نظام إدارة العملاء - جميع الحقوق محفوظة</p>
        </footer>
    </div>

    <!-- مودال إضافة زيارة -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
            <h2>إضافة زيارة جديدة</h2>
            <form method="POST">
                <div class="form-group">
                    <label>تاريخ الزيارة *</label>
                    <input type="date" name="visit_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>وقت الزيارة</label>
                    <input type="time" name="visit_time" class="form-control" value="<?php echo date('H:i'); ?>">
                </div>
                
                <div class="form-group">
                    <label>نوع الزيارة *</label>
                    <select name="visit_type" class="form-control" required>
                        <option value="">اختر النوع</option>
                        <option value="زيارة تسويقية">زيارة تسويقية</option>
                        <option value="زيارة متابعة">زيارة متابعة</option>
                        <option value="توصيل طلبية">توصيل طلبية</option>
                        <option value="تحصيل مستحقات">تحصيل مستحقات</option>
                        <option value="زيارة فنية">زيارة فنية</option>
                        <option value="أخرى">أخرى</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>القائم بالزيارة *</label>
                    <input type="text" name="created_by" class="form-control" placeholder="اسم الموظف" required>
                </div>
                
                <div class="form-group">
                    <label>ملاحظات الزيارة</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="ملاحظات مختصرة عن الزيارة"></textarea>
                </div>
                
                <div class="form-group">
                    <label>📋 تقرير مفصل عن الزيارة</label>
                    <textarea name="report" class="form-control" rows="6" placeholder="اكتب تقرير مفصل عن الزيارة، المحادثات، الملاحظات، والإجراءات المطلوبة..."></textarea>
                </div>
                
                <button type="submit" name="add_visit" class="btn btn-primary">حفظ</button>
                <button type="button" class="btn btn-danger" onclick="document.getElementById('addModal').style.display='none'">إلغاء</button>
            </form>
        </div>
    </div>

    <!-- مودال تعديل زيارة -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
            <h2>تعديل الزيارة</h2>
            <form method="POST">
                <input type="hidden" name="visit_id" id="edit_visit_id">
                
                <div class="form-group">
                    <label>تاريخ الزيارة *</label>
                    <input type="date" name="visit_date" id="edit_visit_date" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>وقت الزيارة</label>
                    <input type="time" name="visit_time" id="edit_visit_time" class="form-control">
                </div>
                
                <div class="form-group">
                    <label>نوع الزيارة *</label>
                    <select name="visit_type" id="edit_visit_type" class="form-control" required>
                        <option value="زيارة تسويقية">زيارة تسويقية</option>
                        <option value="زيارة متابعة">زيارة متابعة</option>
                        <option value="توصيل طلبية">توصيل طلبية</option>
                        <option value="تحصيل مستحقات">تحصيل مستحقات</option>
                        <option value="زيارة فنية">زيارة فنية</option>
                        <option value="أخرى">أخرى</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>القائم بالزيارة *</label>
                    <input type="text" name="created_by" id="edit_created_by" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>ملاحظات الزيارة</label>
                    <textarea name="notes" id="edit_notes" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label>📋 تقرير مفصل عن الزيارة</label>
                    <textarea name="report" id="edit_report" class="form-control" rows="6"></textarea>
                </div>
                
                <button type="submit" name="edit_visit" class="btn btn-primary">تحديث</button>
                <button type="button" class="btn btn-danger" onclick="document.getElementById('editModal').style.display='none'">إلغاء</button>
            </form>
        </div>
    </div>

    <script>
        function viewReport(visitId) {
            const reportRow = document.getElementById('report_' + visitId);
            if (reportRow.style.display === 'none') {
                reportRow.style.display = 'table-row';
            } else {
                reportRow.style.display = 'none';
            }
        }

        function editVisit(visit) {
            document.getElementById('edit_visit_id').value = visit.id;
            document.getElementById('edit_visit_date').value = visit.visit_date;
            document.getElementById('edit_visit_time').value = visit.visit_time;
            document.getElementById('edit_visit_type').value = visit.visit_type;
            document.getElementById('edit_created_by').value = visit.created_by;
            document.getElementById('edit_notes').value = visit.notes;
            document.getElementById('edit_report').value = visit.report;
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