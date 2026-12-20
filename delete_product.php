<?php
require 'config.php'; require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['id']??0);
    $s=$pdo->prepare('SELECT image FROM products WHERE id=?');$s->execute([$id]);$p=$s->fetch();
    $d=$pdo->prepare('DELETE FROM products WHERE id=?');$d->execute([$id]);
    if($p && $p['image'] && is_file(__DIR__.'/uploads/'.$p['image'])) @unlink(__DIR__.'/uploads/'.$p['image']);
}
header('Location: products.php');exit;
