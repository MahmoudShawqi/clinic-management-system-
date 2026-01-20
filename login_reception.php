<?php
// login_reception.php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// إذا كان المستخدم مسجلاً بالفعل، توجيهه مباشرة
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'Receptionist') {
    header("Location: reception_dashboard.php");
    exit();
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=clinic_db1", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';
    
    if (!empty($user) && !empty($pass)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$user]);
        $userData = $stmt->fetch();
        
        if ($userData) {
            if (password_verify($pass, $userData['passwordHash'])) {
                // التحقق من الصلاحية
                if ($userData['role'] === 'Receptionist') {
                    // حفظ بيانات الجلسة
                    $_SESSION['user_id'] = $userData['userId']; // لاحظ: userld وليس userId
                    $_SESSION['role'] = $userData['role'];
                    $_SESSION['username'] = $userData['username'];
                    
                    // إعادة التوجيه مباشرة
                    header("Location: reception_dashboard.php");
                    exit();
                } else {
                    $error = "ليس لديك صلاحية الدخول. دورك: " . $userData['role'];
                }
            } else {
                $error = "كلمة المرور غير صحيحة!";
            }
        } else {
            $error = "اسم المستخدم غير صحيح!";
        }
    } else {
        $error = "الرجاء ملء جميع الحقول";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل دخول موظف الاستقبال</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f0f0; }
        .login-box { 
            width: 350px; 
            margin: 50px auto; 
            padding: 30px; 
            background: white; 
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 { color: #007bff; text-align: center; }
        input { 
            width: 100%; 
            padding: 12px; 
            margin: 10px 0; 
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        button { 
            background: #007bff; 
            color: white; 
            padding: 12px; 
            width: 100%; 
            border: none; 
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover { background: #0056b3; }
        .error { 
            color: red; 
            background: #ffe6e6; 
            padding: 10px; 
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }
        .success { 
            color: green; 
            background: #e7ffe6; 
            padding: 10px; 
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }
        .info { 
            background: #e7f3ff; 
            padding: 15px; 
            margin-top: 20px;
            border-radius: 5px;
            border-right: 4px solid #007bff;
            font-size: 14px;
        }
        .debug-info {
            background: #f8f9fa;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
            border-left: 4px solid #6c757d;
            font-family: monospace;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>تسجيل دخول موظف الاستقبال</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div class="success">✅ تم تحديث كلمة المرور بنجاح! يمكنك الآن تسجيل الدخول.</div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="text" 
                   name="username" 
                   placeholder="اسم المستخدم" 
                   value="reception1" 
                   required>
            
            <input type="password" 
                   name="password" 
                   placeholder="كلمة المرور" 
                   required>
            
            <button type="submit">دخول</button>
        </form>
        
        <div class="info">
            <strong>بيانات الدخول:</strong><br>
            اسم المستخدم: <code>reception1</code><br>
            كلمة المرور: <code>reception123</code>
        </div>
        
        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <div class="debug-info">
            <strong>معلومات التصحيح:</strong><br>
            تم استلام: <?php echo htmlspecialchars($user); ?><br>
            جلسة: <?php echo isset($_SESSION['user_id']) ? 'نعم' : 'لا'; ?>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>