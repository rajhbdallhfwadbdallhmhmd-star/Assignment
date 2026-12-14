مشروع مختبر PHP - قواعد البيانات
================================

محتويات المجلد:
1) main.php        أمثلة PHP الأساسية ودمج PHP مع HTML وجدول تجريبي.
2) db.php          الاتصال بقاعدة البيانات باستخدام PDO.
3) database.sql    إنشاء قاعدة البيانات والجدول وإضافة بيانات أولية.
4) studentpage.php إضافة الطلاب وعرض بياناتهم وشروط العمر والحالة.

طريقة التشغيل على XAMPP:
1. ثبّت XAMPP وافتح XAMPP Control Panel.
2. اضغط Start أمام Apache و MySQL وانتظر ظهور Running.
3. افتح المتصفح على:
   http://localhost/phpmyadmin
4. اختر تبويب Import.
5. اختر ملف database.sql من مجلد المشروع ثم اضغط Import أو Go.
   سيُنشئ ذلك قاعدة البيانات it_lab4_registry وجدول learners.
6. انسخ مجلد PHP_Lab4_Student_Registry إلى:
   C:\xampp\htdocs\
7. افتح المتصفح واكتب:
   http://localhost/PHP_Lab4_Student_Registry/main.php
8. اضغط رابط سجل الطلاب، أو افتح مباشرة:
   http://localhost/PHP_Lab4_Student_Registry/studentpage.php
9. أضف طالبًا تجريبيًا، ثم تحقق من ظهوره في الجدول.

ملاحظات:
- إعدادات db.php الافتراضية تناسب تثبيت XAMPP المحلي الشائع:
  المستخدم root وكلمة المرور فارغة.
- إذا كنت قد وضعت كلمة مرور لمستخدم MySQL root، عدّل قيمة $password في db.php.
- يجب أن تكون أسماء قاعدة البيانات والجدول والأعمدة في database.sql مطابقة لما هو مستخدم في db.php و studentpage.php.
- هذا مشروع تدريبي. افهم الأكواد وجرّب إدخال بيانات بنفسك قبل تسليمه.
