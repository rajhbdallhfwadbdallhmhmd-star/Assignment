<?php
require 'config.php'; require_admin();
$page_title = 'لوحة التحكم';
$totalProducts = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalUsers = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalValue = (float)$pdo->query('SELECT COALESCE(SUM(price-discount),0) FROM products')->fetchColumn();
require 'layout_top.php';
?>
<div class="page-head"><div><span class="eyebrow">نظرة عامة</span><h1>لوحة التحكم</h1><p>مرحباً بك، يمكنك إدارة المتجر من هنا.</p></div><a class="btn primary" href="product_form.php">＋ إضافة منتج</a></div>
<section class="stats"><article class="stat"><span>عدد المنتجات</span><strong><?=$totalProducts?></strong><small>منتج مسجل</small></article><article class="stat"><span>حسابات المستخدمين</span><strong><?=$totalUsers?></strong><small>حساب في النظام</small></article><article class="stat"><span>إجمالي الأسعار بعد الخصم</span><strong><?=number_format($totalValue,2)?></strong><small>القيمة الإجمالية</small></article></section>
<section class="panel"><h2>إجراءات سريعة</h2><div class="quick-grid"><a href="product_form.php">إضافة منتج جديد <b>←</b></a><a href="products.php">استعراض المنتجات <b>←</b></a><a href="users.php">إدارة حسابات المستخدمين <b>←</b></a></div></section>
<?php require 'layout_bottom.php'; ?>
