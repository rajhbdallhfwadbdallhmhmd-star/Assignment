<?php
require_once "db.php";

$message = "";

// عند إرسال النموذج، تُضاف بيانات الطالب إلى قاعدة البيانات
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["learner_name"] ?? "");
    $age = filter_input(INPUT_POST, "learner_age", FILTER_VALIDATE_INT);
    $status = filter_input(INPUT_POST, "learner_status", FILTER_VALIDATE_INT);
    $grade = filter_input(INPUT_POST, "learner_grade", FILTER_VALIDATE_FLOAT);

    if ($name === "" || $age === false || $age === null || $age < 1 ||
        !in_array($status, [0, 1], true) ||
        $grade === false || $grade === null || $grade < 0 || $grade > 100) {
        $message = "يرجى إدخال بيانات صحيحة، والدرجة من 0 إلى 100.";
    } else {
        $insertSql = "INSERT INTO learners
            (learner_name, learner_age, learner_status, learner_grade)
            VALUES (:name, :age, :status, :grade)";
        $insertStmt = $pdo->prepare($insertSql);
        $insertStmt->execute([
            ":name" => $name,
            ":age" => $age,
            ":status" => $status,
            ":grade" => $grade
        ]);

        // إعادة التوجيه لمنع تكرار الإضافة عند تحديث الصفحة
        header("Location: studentpage.php?added=1");
        exit;
    }
}

if (isset($_GET["added"])) {
    $message = "تمت إضافة الطالب بنجاح.";
}

// جلب بيانات الطلاب من الجدول
$selectSql = "SELECT learner_id, learner_name, learner_age,
              learner_status, learner_grade
              FROM learners ORDER BY learner_id ASC";
$students = $pdo->query($selectSql)->fetchAll();
$totalStudents = count($students);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>سجل الطلاب</title>
    <style>
        * { box-sizing:border-box; }
        body { margin:0; padding:28px; font-family:Tahoma,Arial,sans-serif; background:#eef3f6; color:#243746; }
        .container { max-width:1050px; margin:auto; }
        .panel { background:#fff; padding:22px; margin-bottom:22px; border-radius:12px; box-shadow:0 3px 14px #20304012; }
        h1,h2 { color:#176b87; margin-top:0; }
        .form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; }
        label { display:block; font-weight:bold; margin-bottom:6px; }
        input,select { width:100%; padding:11px; border:1px solid #bdcbd3; border-radius:7px; font:inherit; }
        button { margin-top:16px; padding:11px 25px; border:0; border-radius:7px; background:#176b87; color:white; font:inherit; cursor:pointer; }
        table { width:100%; border-collapse:collapse; background:white; }
        th,td { padding:12px 9px; border:1px solid #d5dee3; text-align:center; }
        th { background:#176b87; color:white; }
        tbody tr:nth-child(even) { background:#f4f8fa; }
        .pass { color:#16834a; font-weight:bold; }
        .fail { color:#c0392b; font-weight:bold; }
        .notice { padding:11px; background:#e8f5ee; border-radius:7px; margin-bottom:15px; }
        .error { background:#fff0ee; }
        .count { color:#526775; margin-bottom:12px; }
        @media(max-width:650px) { body{padding:12px} .form-grid{grid-template-columns:1fr} .table-wrap{overflow-x:auto} }
    </style>
</head>
<body>
<div class="container">
    <section class="panel">
        <h1>سجل الطلاب</h1>
        <p>نموذج تدريبي لإضافة بيانات الطلاب وعرضها باستخدام PHP و PDO و MySQL.</p>

        <?php if ($message !== ""): ?>
            <div class="notice <?php echo (isset($_GET["added"]) ? "" : "error"); ?>">
                <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
            </div>
        <?php endif; ?>

        <h2>إضافة طالب جديد</h2>
        <form method="POST" action="">
            <div class="form-grid">
                <div>
                    <label for="learner_name">اسم الطالب</label>
                    <input id="learner_name" type="text" name="learner_name" maxlength="100" required>
                </div>
                <div>
                    <label for="learner_age">العمر</label>
                    <input id="learner_age" type="number" name="learner_age" min="1" required>
                </div>
                <div>
                    <label for="learner_status">الحالة</label>
                    <select id="learner_status" name="learner_status">
                        <option value="1">ناجح</option>
                        <option value="0">راسب</option>
                    </select>
                </div>
                <div>
                    <label for="learner_grade">الدرجة</label>
                    <input id="learner_grade" type="number" name="learner_grade" min="0" max="100" step="0.01" required>
                </div>
            </div>
            <button type="submit">إضافة الطالب</button>
        </form>
    </section>

    <section class="panel">
        <h2>بيانات الطلاب المسجلة</h2>
        <p class="count">عدد الطلاب: <?php echo $totalStudents; ?></p>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>رقم الطالب</th>
                        <th>اسم الطالب</th>
                        <th>العمر</th>
                        <th>الحالة</th>
                        <th>الدرجة</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($totalStudents > 0): ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo (int)$student["learner_id"]; ?></td>
                            <td><?php echo htmlspecialchars($student["learner_name"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td>
                                <?php
                                if ((int)$student["learner_age"] >= 18) {
                                    echo '<span class="pass">18 أو أكثر</span>';
                                } else {
                                    echo '<span class="fail">أقل من 18</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?php if ((int)$student["learner_status"] === 1): ?>
                                    <span class="pass">ناجح</span>
                                <?php else: ?>
                                    <span class="fail">راسب</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars((string)$student["learner_grade"], ENT_QUOTES, "UTF-8"); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5">لا توجد بيانات طلاب حتى الآن.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p><a href="main.php">العودة إلى أمثلة PHP الأساسية</a></p>
    </section>
</div>
</body>
</html>
