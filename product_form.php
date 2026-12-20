<?php
require 'config.php'; require_admin();
$id = (int)($_GET['id'] ?? 0);
$product = ['name'=>'','price'=>'','discount'=>'','image'=>''];
if ($id) { $s=$pdo->prepare('SELECT * FROM products WHERE id=?'); $s->execute([$id]); $product=$s->fetch(); if(!$product){http_response_code(404);exit('المنتج غير موجود');} }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['name']??''); $price=(float)($_POST['price']??-1); $discount=(float)($_POST['discount']??-1);
    if($name==='' || $price<0 || $discount<0 || $discount>$price){$error='تحقق من الاسم والسعر والخصم؛ يجب ألا يتجاوز الخصم سعر المنتج.';}
    else {
        $image=$product['image'] ?? null;
        if(!empty($_FILES['image']['name'])){
            $allowed=['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp'];
            $ext=strtolower(pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION));
            if(!isset($allowed[$ext]) || $_FILES['image']['error']!==UPLOAD_ERR_OK || $_FILES['image']['size']>3*1024*1024){$error='اختر صورة JPG أو PNG أو WEBP لا يتجاوز حجمها 3MB.';}
            else {
                $finfo=new finfo(FILEINFO_MIME_TYPE); $mime=$finfo->file($_FILES['image']['tmp_name']);
                if($mime!==$allowed[$ext]){$error='نوع الصورة غير صالح.';}
                else {$image=bin2hex(random_bytes(12)).'.'.$ext; if(!move_uploaded_file($_FILES['image']['tmp_name'],__DIR__.'/uploads/'.$image)){$error='تعذر حفظ الصورة.';}}
            }
        }
        if(!$error){
            if($id){$q=$pdo->prepare('UPDATE products SET name=?,price=?,discount=?,image=? WHERE id=?');$q->execute([$name,$price,$discount,$image,$id]);}
            else {$q=$pdo->prepare('INSERT INTO products(name,price,discount,image) VALUES(?,?,?,?)');$q->execute([$name,$price,$discount,$image]);}
            header('Location: products.php');exit;
        }
    }
}
$page_title=$id?'تعديل منتج':'إضافة منتج'; require 'layout_top.php';
?>
<div class="page-head"><div><span class="eyebrow">إدارة المخزون</span><h1><?=$id?'تعديل بيانات المنتج':'إضافة منتج جديد'?></h1><p>أدخل بيانات المنتج واحفظها في قاعدة البيانات.</p></div><a class="btn light" href="products.php">العودة للمنتجات</a></div>
<section class="panel form-panel"><?php if($error): ?><div class="alert"><?=h($error)?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="form-grid"><div class="field wide"><label>اسم المنتج</label><input name="name" value="<?=h($product['name'])?>" required maxlength="150" placeholder="مثال: عصير تفاح"></div>
<div class="field"><label>سعر المنتج</label><input type="number" min="0" step="0.01" name="price" value="<?=h((string)$product['price'])?>" required></div>
<div class="field"><label>كوبون الخصم</label><input type="number" min="0" step="0.01" name="discount" value="<?=h((string)$product['discount'])?>" required></div>
<div class="field wide"><label>صورة المنتج</label><input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/*"><small>الأنواع المسموحة JPG وPNG وWEBP، بحد أقصى 3MB.</small></div>
<?php if($product['image']): ?><div class="field wide"><small>الصورة الحالية: <?=h($product['image'])?></small></div><?php endif; ?>
<div class="field wide"><div class="calc-preview">المبلغ المتبقي = سعر المنتج − كوبون الخصم</div></div><div class="field wide"><button class="btn primary">حفظ البيانات</button></div></form></section>
<?php require 'layout_bottom.php'; ?>
