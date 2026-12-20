<?php
require 'config.php'; require_login();
$page_title = 'منتجات المتجر';
$products = $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
$isAdmin = $_SESSION['user']['role'] === 'admin';
require 'layout_top.php';
?>
<div class="page-head"><div><span class="eyebrow">كتالوج المتجر</span><h1>المنتجات</h1><p>استعرض المنتجات والأسعار والخصومات المتاحة.</p></div><?php if($isAdmin): ?><a class="btn primary" href="product_form.php">＋ منتج جديد</a><?php endif; ?></div>
<?php if (!$products): ?><div class="empty panel"><div class="empty-icon">▦</div><h2>لا توجد منتجات حتى الآن</h2><p>سيتم عرض المنتجات هنا بعد إضافتها.</p><?php if($isAdmin): ?><a class="btn primary" href="product_form.php">إضافة أول منتج</a><?php endif; ?></div>
<?php else: ?><div class="product-grid"><?php foreach($products as $p): $remaining=max(0,(float)$p['price']-(float)$p['discount']); ?>
<article class="product-card"><div class="product-image"><?php if($p['image'] && is_file(__DIR__.'/uploads/'.$p['image'])): ?><img src="uploads/<?=h($p['image'])?>" alt="<?=h($p['name'])?>"><?php else: ?><span>صورة المنتج</span><?php endif; ?></div><div class="product-info"><h3><?=h($p['name'])?></h3><div class="price-row"><span>السعر</span><b><?=number_format((float)$p['price'],2)?> ر.ي</b></div><div class="price-row"><span>كوبون الخصم</span><b><?=number_format((float)$p['discount'],2)?> ر.ي</b></div><div class="remaining"><span>المبلغ المتبقي</span><strong><?=number_format($remaining,2)?> ر.ي</strong></div>
<?php if($isAdmin): ?><div class="card-actions"><a class="btn light" href="product_form.php?id=<?=$p['id']?>">تعديل</a><form method="post" action="delete_product.php" onsubmit="return confirm('هل تريد حذف هذا المنتج؟')"><input type="hidden" name="id" value="<?=$p['id']?>"><button class="btn danger">حذف</button></form></div><?php endif; ?></div></article>
<?php endforeach; ?></div><?php endif; ?>
<?php require 'layout_bottom.php'; ?>
