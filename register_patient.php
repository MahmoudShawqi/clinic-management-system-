<?php
// register_patient.php - النسخة المصححة بناءً على هيكل الجدول
session_start();

// تحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: working_login.php");
    exit();
}

// تحقق من الصلاحية - موظف استقبال فقط
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Receptionist') {
    die("<h2 style='color: red; text-align: center; margin-top: 50px;'>
        ❌ غير مصرح لك بالدخول.<br>
        فقط موظفو الاستقبال يمكنهم تسجيل المرضى.
        </h2>");
}

// الاتصال بقاعدة البيانات
try {
    $pdo = new PDO("mysql:host=localhost;dbname=clinic_db1", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // استقبال البيانات من النموذج
    $fullName = trim($_POST['fullName'] ?? '');
    $dob = $_POST['dob'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    // التحقق من الحقول المطلوبة
    if (empty($fullName) || empty($dob) || empty($gender) || empty($phone)) {
        $message = "<div style='color: red;'>❌ الرجاء ملء جميع الحقول المطلوبة</div>";
    } else {
        // إنشاء معرف مريض فريد (يجب أن يكون 20 حرفاً أو أقل)
        $year = date("Y");
        $random = rand(1000, 9999);
        $patientId = "PAT-" . $year . "-" . $random;
        
        // التحقق من عدم تكرار معرف المريض
        try {
            $checkStmt = $pdo->prepare("SELECT patientId FROM patients WHERE patientId = ?");
            $checkStmt->execute([$patientId]);
            
            if ($checkStmt->fetch()) {
                // إذا كان المعرف موجوداً، أنشئ واحداً جديداً
                $patientId = "PAT-" . $year . "-" . rand(10000, 99999);
            }
            
            // إدخال المريض في قاعدة البيانات - فقط الأعمدة الموجودة في الجدول
            $stmt = $pdo->prepare("INSERT INTO patients (patientId, fullName, dateOfBirth, gender, phone, email, address) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([$patientId, $fullName, $dob, $gender, $phone, $email, $address]);
            
            $message = "<div style='color: green; background: #e7ffe6; padding: 15px; border-radius: 5px;'>
                        ✅ تم تسجيل المريض بنجاح!<br>
                        <strong>رقم الملف:</strong> $patientId<br>
                        <strong>اسم المريض:</strong> $fullName<br>
                        <strong>التاريخ:</strong> " . date('Y-m-d H:i') . "
                        </div>";
            
            // تفريغ الحقول بعد الإدخال الناجح
            $_POST = array();
            
        } catch (PDOException $e) {
            $message = "<div style='color: red;'>❌ خطأ في قاعدة البيانات: " . 
                      htmlspecialchars($e->getMessage()) . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل مريض جديد</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .header {
            background: linear-gradient(135deg, #2c3e50, #4a6491);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
            text-align: center;
            margin-bottom: 0;
        }
        
        .header h1 {
            margin-bottom: 10px;
            font-size: 24px;
        }
        
        .user-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 14px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .form-container {
            padding: 30px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group.full-width {
            grid-column: span 2;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        label.required::after {
            content: " *";
            color: #e74c3c;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .btn {
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            flex: 1;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
        }
        
        .btn-submit:hover {
            background: linear-gradient(135deg, #229954, #27ae60);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3);
        }
        
        .btn-back {
            background: linear-gradient(135deg, #7f8c8d, #95a5a6);
            color: white;
        }
        
        .btn-back:hover {
            background: linear-gradient(135deg, #6c7b7d, #7f8c8d);
            transform: translateY(-2px);
        }
        
        .btn-clear {
            background: linear-gradient(135deg, #e67e22, #f39c12);
            color: white;
        }
        
        .btn-clear:hover {
            background: linear-gradient(135deg, #d35400, #e67e22);
        }
        
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-weight: 600;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .info-box {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-right: 4px solid #2196f3;
        }
        
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .form-group.full-width {
                grid-column: span 1;
            }
            
            .buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏥 تسجيل مريض جديد</h1>
            <div class="user-info">
                🔷 المستخدم: <?php echo htmlspecialchars($_SESSION['username'] ?? 'غير معروف'); ?> | 
                🏷️ الدور: <?php echo htmlspecialchars($_SESSION['role'] ?? 'غير معروف'); ?>
            </div>
        </div>
        
        <div class="form-container">
            <div class="info-box">
                📝 <strong>تعليمات:</strong> قم بملء البيانات التالية لتسجيل مريض جديد في النظام.
                الحقول التي تحمل علامة (*) إلزامية.
            </div>
            
            <?php 
            if (!empty($message)) {
                $message_class = (strpos($message, '✅') !== false || strpos($message, 'تم تسجيل') !== false) 
                               ? 'success-message' 
                               : 'error-message';
                echo '<div class="message ' . $message_class . '">';
                echo $message;
                echo '</div>';
            }
            ?>
            
            <form method="POST" id="patientForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="fullName" class="required">الاسم الكامل</label>
                        <input type="text" id="fullName" name="fullName" 
                               value="<?php echo htmlspecialchars($_POST['fullName'] ?? ''); ?>"
                               placeholder="أدخل الاسم الكامل للمريض" required
                               maxlength="100">
                    </div>
                    
                    <div class="form-group">
                        <label for="dob" class="required">تاريخ الميلاد</label>
                        <input type="date" id="dob" name="dob" 
                               value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>"
                               max="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="gender" class="required">الجنس</label>
                        <select id="gender" name="gender" required>
                            <option value="">-- اختر الجنس --</option>
                            <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'selected' : ''; ?>>ذكر</option>
                            <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'selected' : ''; ?>>أنثى</option>
                            <option value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Other') ? 'selected' : ''; ?>>أخرى</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone" class="required">رقم الهاتف</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                               placeholder="مثال: 0550123456" required
                               maxlength="20">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">البريد الإلكتروني</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                               placeholder="patient@example.com"
                               maxlength="100">
                    </div>
                    
                    <div class="form-group full-width">
                        <label for="address">العنوان</label>
                        <textarea id="address" name="address" 
                                  placeholder="أدخل العنوان التفصيلي للمريض"
                                  rows="3"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                    </div>
                </div>
                
                <div class="buttons">
                    <button type="submit" class="btn btn-submit">
                        💾 حفظ بيانات المريض
                    </button>
                    
                    <button type="button" class="btn btn-clear" onclick="clearForm()">
                        🗑️ مسح النموذج
                    </button>
                    
                    <a href="dashboard_simple.php" class="btn btn-back">
                        ↩️ العودة للوحة التحكم
                    </a>
                </div>
            </form>
            
            <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; font-size: 14px;">
                <strong>معلومات تقنية:</strong><br>
                • معرف المريض يتم إنشاؤه تلقائياً<br>
                • الحقول المسموح بها: patientId, fullName, dateOfBirth, gender, phone, email, address<br>
                • حقل email و address اختياريان
            </div>
        </div>
    </div>
    
    <script>
        function clearForm() {
            if (confirm('هل أنت متأكد من مسح جميع الحقول؟')) {
                document.getElementById('patientForm').reset();
            }
        }
        
        // تحديد تاريخ اليوم كأقصى تاريخ للميلاد
        document.getElementById('dob').max = new Date().toISOString().split('T')[0];
        
        // التحقق من صحة البيانات قبل الإرسال
        document.getElementById('patientForm').addEventListener('submit', function(e) {
            const fullName = document.getElementById('fullName').value.trim();
            const phone = document.getElementById('phone').value.trim();
            
            if (fullName === '') {
                e.preventDefault();
                alert('الرجاء إدخال الاسم الكامل للمريض');
                document.getElementById('fullName').focus();
                return false;
            }
            
            if (phone === '') {
                e.preventDefault();
                alert('الرجاء إدخال رقم الهاتف');
                document.getElementById('phone').focus();
                return false;
            }
            
            // التحقق من صحة رقم الهاتف (أرقام فقط، 10 أرقام على الأقل)
            const phoneRegex = /^[0-9]{10,}$/;
            const cleanPhone = phone.replace(/\D/g, '');
            
            if (!phoneRegex.test(cleanPhone)) {
                e.preventDefault();
                alert('الرجاء إدخال رقم هاتف صحيح (10 أرقام على الأقل)');
                document.getElementById('phone').focus();
                return false;
            }
            
            if (confirm('هل أنت متأكد من حفظ بيانات المريض؟')) {
                return true;
            } else {
                e.preventDefault();
                return false;
            }
        });
    </script>
</body>
</html>