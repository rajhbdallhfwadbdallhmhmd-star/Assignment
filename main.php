<?php
// أمثلة أساسية على PHP: الطباعة والتعليقات والمتغيرات والعمليات الحسابية

echo "مرحباً بك في مختبر PHP";
echo "<br>";
echo "التعامل مع PHP و HTML";

echo "<p style='color:#176b87'>هذا نص تمت طباعته باستخدام echo.</p>";

// يمكن كتابة التعليقات باستخدام // أو # أو /* ... */

// المتغيرات وأنواع البيانات
$studentName = "سامي";
$studentNumber = 12;
$average = 87.5;
$isActive = true;
$emptyValue = null;

echo "<hr>";
echo "اسم المتغير: " . $studentName . "<br>";
echo "الرقم: " . $studentNumber . "<br>";
echo "المعدل: " . $average . "<br>";

// العمليات الحسابية
$firstNumber = 18;
$secondNumber = 4;
$sum = $firstNumber + $secondNumber;
$product = $firstNumber * $secondNumber;

echo "ناتج الجمع: " . $sum . "<br>";
echo "ناتج الضرب: " . $product . "<br>";

// مثال بسيط على تحويل نوع البيانات
$textNumber = "25";
$convertedNumber = (int)$textNumber;
echo "بعد التحويل إلى عدد صحيح: " . ($convertedNumber + 5) . "<br>";

// الثوابت
define("COURSE_TITLE", "برمجة الويب باستخدام PHP");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>أمثلة PHP الأساسية</title>
    <style>
        body { font-family: Tahoma, Arial, sans-serif; background:#f3f6f8; margin:30px; color:#243746; }
        .card { max-width:850px; margin:20px auto; padding:22px; background:white; border-radius:12px; }
        h1 { color:#176b87; }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th,td { border:1px solid #ccd5dc; padding:10px; text-align:center; }
        th { background:#176b87; color:white; }
    </style>
</head>
<body>
<section class="card">
    <h1><?php echo COURSE_TITLE; ?></h1>
    <p>هذه الصفحة تعرض أمثلة على إخراج PHP ودمجه مع HTML.</p>
    <p>اسم الطالب في المثال: <strong><?php echo $studentName; ?></strong></p>

    <h2>جدول بيانات تجريبي</h2>
    <table>
        <thead>
            <tr>
                <th>الرقم</th>
                <th>اسم الطالب</th>
                <th>المقرر</th>
                <th>الدرجة</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $examples = [
                ["201", "سامي عبدالله", "قواعد البيانات", "92"],
                ["202", "مريم علي", "برمجة الويب", "86"],
                ["203", "فهد حسن", "مبادئ الحاسوب", "78"]
            ];

            foreach ($examples as $row) {
                echo "<tr>";
                foreach ($row as $cell) {
                    echo "<td>" . htmlspecialchars($cell, ENT_QUOTES, "UTF-8") . "</td>";
                }
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
    <p><a href="studentpage.php">الانتقال إلى سجل الطلاب المرتبط بقاعدة البيانات</a></p>
</section>
</body>
</html>
