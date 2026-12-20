<?php
require 'config.php';
if (!empty($_SESSION['user'])) {
    header('Location: ' . ($_SESSION['user']['role'] === 'admin' ? 'dashboard.php' : 'products.php'));
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role']];
        header('Location: ' . ($user['role'] === 'admin' ? 'dashboard.php' : 'products.php'));
        exit;
    }
    $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
}
?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>تسجيل الدخول</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page"><main class="login-card"><div class="brand-mark">SM</div><h1>متجر النخبة</h1><p class="muted">سجّل الدخول للمتابعة</p>
<?php if ($error): ?><div class="alert"><?=h($error)?></div><?php endif; ?>
<form method="post"><label>اسم المستخدم</label><input name="username" required autocomplete="username"><label>كلمة المرور</label><input type="password" name="password" required autocomplete="current-password"><button class="btn primary full">دخول النظام</button></form>
<p class="hint">حساب المسؤول الافتراضي: admin / Admin@123</p></main></body></html>
