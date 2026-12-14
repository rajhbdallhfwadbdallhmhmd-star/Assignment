<?php
// إعدادات الاتصال بقاعدة البيانات المحلية
$host = "localhost";
$dbname = "it_lab4_registry";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("تعذر الاتصال بقاعدة البيانات. تأكد من تشغيل MySQL وإنشاء قاعدة البيانات.");
}
?>
