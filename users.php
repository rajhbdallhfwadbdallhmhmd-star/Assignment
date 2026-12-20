<?php
require 'config.php'; require_admin();
$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=trim($_POST['username']??'');$password=$_POST['password']??'';$role=$_POST['role']??'enduser';
    if(!preg_match('/^[a-zA-Z0-9_.-]{3,60}$/',$username) || strlen($password)<6 || !in_array($role,['admin','enduser'],true)){$error='اسم المستخدم من 3 أحرف على الأقل، وكلمة المرور 6 أحرف على الأقل.';}
    else {try{$s=$pdo->prepare('INSERT INTO users(username,password_hash,role) VALUES(?,?,?)');$s->execute([$username,password_hash($password,PASSWORD_DEFAULT),$role]);$success='تم إنشاء الحساب بنجاح.';}catch(PDOException $e){$error='اسم المستخدم مستخدم مسبقاً.';}}
}
$users=$pdo->query('SELECT id,username,role,created_at FROM users ORDER BY id DESC')->fetchAll();
$page_title='إدارة المستخدمين';require 'layout_top.php';
?>
<div class="page-head"><div><span class="eyebrow">الحسابات والصلاحيات</span><h1>إدارة المستخدمين</h1><p>أنشئ حساباً وحدد الصلاحية المناسبة له.</p></div></div>
<section class="panel"><h2>إنشاء حساب</h2><?php if($error):?><div class="alert"><?=h($error)?></div><?php endif;?><?php if($success):?><div class="success"><?=h($success)?></div><?php endif;?>
<form method="post" class="form-grid"><div class="field"><label>اسم المستخدم</label><input name="username" required minlength="3"></div><div class="field"><label>كلمة المرور</label><input type="password" name="password" required minlength="6"></div><div class="field"><label>نوع الحساب</label><select name="role"><option value="enduser">enduser</option><option value="admin">admin</option></select></div><div class="field"><button class="btn primary">حفظ المستخدم</button></div></form></section>
<section class="panel"><h2>الحسابات المسجلة</h2><div class="table-wrap"><table><thead><tr><th>اسم المستخدم</th><th>نوع الحساب</th><th>تاريخ الإنشاء</th></tr></thead><tbody><?php foreach($users as $u):?><tr><td><?=h($u['username'])?></td><td><span class="badge"><?=h($u['role'])?></span></td><td><?=h($u['created_at'])?></td></tr><?php endforeach;?></tbody></table></div></section>
<?php require 'layout_bottom.php'; ?>
