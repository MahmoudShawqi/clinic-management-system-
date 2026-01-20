<?php
// reset_password.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $pdo = new PDO("mysql:host=localhost;dbname=clinic_db1", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $username = 'reception1';
    $new_password = 'reception123'; // الكلمة التي تريدها
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    // تحديث كلمة المرور
    $stmt = $pdo->prepare("UPDATE users SET passwordHash = ? WHERE username = ?");
    $stmt->execute([$hashed_password, $username]);
    
    echo "<h2 style='color: green;'>✅ تم تحديث كلمة المرور بنجاح!</h2>";
    echo "<p>اسم المستخدم: <strong>$username</strong></p>";
    echo "<p>كلمة المرور الجديدة: <strong>$new_password</strong></p>";
    echo "<p><a href='login_reception.php'>اضغط هنا لتسجيل الدخول</a></p>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>