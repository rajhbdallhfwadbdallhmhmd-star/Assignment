<?php require_once 'config.php'; require_login(); ?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($page_title ?? 'إدارة المتجر')?></title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="topbar"><a class="brand" href="<?= $_SESSION['user']['role']==='admin' ? 'dashboard.php':'products.php' ?>"><span class="brand-mark small">SM</span> متجر النخبة</a><div class="top-user"><span><?=h($_SESSION['user']['username'])?></span><a class="logout" href="logout.php">تسجيل الخروج</a></div></header>
<div class="shell"><aside class="sidebar"><div class="side-label">القائمة الرئيسية</div>
<?php if ($_SESSION['user']['role']==='admin'): ?><a href="dashboard.php">لوحة التحكم</a><a href="product_form.php">إضافة منتج</a><a href="products.php">عرض المنتجات</a><a href="users.php">إدارة المستخدمين</a><?php else: ?><a href="products.php">منتجات المتجر</a><?php endif; ?>
<div class="side-note">نظام إدارة المنتجات<br><small>إعداد: عبدالله فؤاد عبدالله راجح</small></div></aside><main class="content">
