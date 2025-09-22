<?php
session_start();
require_once 'connect.php';

// التحقق من الجلسة
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'hr') {
    header("Location: index.php");
    exit;
}

// متغير للنتائج
$results = [];

// إذا الفورم انرسل
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $qualification = $_POST['qualification'] ?? '';
    $specialization = $_POST['specialization'] ?? '';
    $skills = $_POST['skills'] ?? '';
    $location = $_POST['location'] ?? '';

    // البحث باستخدام LIKE عشان يطلع نتائج تقريبية
    $query = "SELECT * FROM cvs WHERE qualification LIKE :qualification AND specialization LIKE :specialization AND skills LIKE :skills AND location LIKE :location";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        ':qualification' => "%$qualification%",
        ':specialization' => "%$specialization%",
        ':skills' => "%$skills%",
        ':location' => "%$location%"
    ]);

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>لوحة مسؤول التوظيف</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- نموذج التصفية -->
<section>
    <form id="filter-form" method="POST">
        <label for="qualification">المؤهل العلمي:</label>
        <select name="qualification" id="qualification">
            <option value="">اختر</option>
            <option value="diploma">دبلوم</option>
            <option value="bachelor">بكالوريوس</option>
            <option value="master">ماجستير</option>
            <option value="phd">دكتوراه</option>
        </select>

        <label for="specialization">التخصص:</label>
        <input type="text" name="specialization" id="specialization">

        <label for="skills">المهارات:</label>
        <input type="text" name="skills" id="skills">

        <label for="location">الموقع الجغرافي:</label>
        <input type="text" name="location" id="location">

        <button type="submit">بحث</button>
    </form>
</section>

<!-- عرض النتائج -->
<section style="width: 90%; margin: 2rem auto;">
    <h2>النتائج:</h2>
    <?php if (count($results) == 0 && $_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <p>لا توجد نتائج مطابقة.</p>
    <?php else: ?>
        <?php foreach ($results as $cv): ?>
            <div style="background-color: #fff; padding: 1.5rem; margin-bottom: 1rem; border-radius: 8px;">
                <p><strong>الاسم:</strong> <?= htmlspecialchars($cv['name']) ?></p>
                <p><strong>المؤهل:</strong> <?= htmlspecialchars($cv['qualification']) ?></p>
                <p><strong>التخصص:</strong> <?= htmlspecialchars($cv['specialization']) ?></p>
                <p><strong>المهارات:</strong> <?= htmlspecialchars($cv['skills']) ?></p>
                <p><strong>الموقع:</strong> <?= htmlspecialchars($cv['location']) ?></p>
                <a href="downloads/<?= htmlspecialchars($cv['cv_file']) ?>" download>تحميل السيرة الذاتية</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

</body>
</html>