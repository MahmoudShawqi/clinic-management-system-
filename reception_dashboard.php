<?php
// reception_dashboard.php
session_start();

// إذا لم يكن مسجلاً، ارجع لصفحة الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login_reception.php");
    exit();
}

// إذا لم يكن موظف استقبال
if ($_SESSION['role'] !== 'Receptionist') {
    die(" غير مصرح لك بالدخول. صلاحيتك: " . $_SESSION['role']);
}

// الاتصال بقاعدة البيانات
try {
    $pdo = new PDO("mysql:host=localhost;dbname=clinic_db1", "root", "");
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم الاستقبال</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f5f5f5; }
        .header { 
            background: linear-gradient(135deg, #007bff, #6610f2); 
            color: white; 
            padding: 20px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .menu { 
            background: white; 
            padding: 15px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .menu a {
            margin: 0 15px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .menu a:hover {
            background: #007bff;
            color: white;
        }
        .content { 
            padding: 30px; 
            max-width: 1200px; 
            margin: 0 auto; 
        }
        .welcome-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            text-align: center;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .stat-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        .stat-box:hover {
            transform: translateY(-5px);
        }
        .stat-box h3 {
            color: #666;
            margin-bottom: 10px;
        }
        .stat-box .number {
            font-size: 36px;
            font-weight: bold;
            color: #007bff;
        }
        .btn {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin: 5px;
        }
        .btn-blue { background: #007bff; }
        .btn-red { 
            background: #dc3545; 
            float: left;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🏥 عيادة الحياة - لوحة تحكم الاستقبال</h1>
        <p>
            مرحباً <strong><?php echo $_SESSION['username']; ?></strong> | 
            الدور: <strong><?php echo $_SESSION['role']; ?></strong> | 
            <a href="logout.php" style="color: white; text-decoration: underline;">تسجيل خروج</a>
        </p>
    </div>
    
    <div class="menu">
        <a href="add_patient.php">➕ إضافة مريض</a>
        <a href="view_appointments.php">📅 المواعيد</a>
        <a href="search_patient.php">🔍 بحث مرضى</a>
        <a href="reports.php">📊 التقارير</a>
        <a href="today_schedule.php">🗓️ جدول اليوم</a>
        <a href="billing.php">💰 الفواتير</a>
    </div>
    
    <div class="content">
        <div class="welcome-box">
            <h2 style="color: #007bff;">✅ تم تسجيل دخولك بنجاح!</h2>
            <p style="font-size: 18px; color: #666;">
                يمكنك الآن البدء في استخدام نظام إدارة العيادة
            </p>
            <a href="add_patient.php" class="btn">بدء العمل</a>
            <a href="view_appointments.php" class="btn btn-blue">عرض المواعيد</a>
            <a href="logout.php" class="btn btn-red">تسجيل خروج</a>
        </div>
        
        <h2>📈 الإحصائيات</h2>
        <div class="stats">
            <div class="stat-box">
                <h3>المواعيد اليوم</h3>
                <div class="number">12</div>
                <p>مريض</p>
            </div>
            <div class="stat-box">
                <h3>المرضى الجدد</h3>
                <div class="number">3</div>
                <p>هذا الأسبوع</p>
            </div>
            <div class="stat-box">
                <h3>في الانتظار</h3>
                <div class="number">5</div>
                <p>مريض الآن</p>
            </div>
            <div class="stat-box">
                <h3>الفواتير</h3>
                <div class="number">8,750</div>
                <p>ريال (اليوم)</p>
            </div>
        </div>
        
        <h2 style="margin-top: 40px;">🚀 إجراءات سريعة</h2>
        <div style="background: white; padding: 20px; border-radius: 10px;">
            <button onclick="location.href='add_patient.php'" style="padding: 15px; margin: 10px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
                إضافة مريض جديد
            </button>
            <button onclick="location.href='quick_appointment.php'" style="padding: 15px; margin: 10px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer;">
                حجز موعد سريع
            </button>
            <button onclick="location.href='emergency.php'" style="padding: 15px; margin: 10px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer;">
                حالة طارئة
            </button>
        </div>
    </div>
</body>
</html>