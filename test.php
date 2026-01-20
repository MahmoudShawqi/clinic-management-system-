<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PHP Version: " . PHP_VERSION . "<br>";
echo "Testing array syntax...<br>";

// اختبار الصيغة التي قد تسبب الخطأ
$test = ["key" => "value"]; // هذه صحيحة
echo "Array test passed!<br>";

// اختبار PDO
try {
    $pdo = new PDO("mysql:host=localhost;dbname=clinic_db1", "root", "");
    echo "PDO connection successful!";
} catch (Exception $e) {
    echo "PDO Error: " . $e->getMessage();
}
?>