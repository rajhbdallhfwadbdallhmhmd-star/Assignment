<?php
declare(strict_types=1);
session_start();

$host = 'localhost';
$dbname = 'abdullah_store';
$dbuser = 'root';
$dbpass = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $dbuser,
        $dbpass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    exit('تعذر الاتصال بقاعدة البيانات. تأكد من تشغيل MySQL واستيراد database.sql.');
}

function h(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
function require_login(): void {
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}
function require_admin(): void {
    require_login();
    if ($_SESSION['user']['role'] !== 'admin') {
        header('Location: products.php');
        exit;
    }
}
