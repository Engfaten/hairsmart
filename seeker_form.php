<?php
session_start();
require_once 'connect.php'; // تأكد أن ملف الاتصال موجود

// التحقق من الجلسة وصلاحية المستخدم
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'job_seeker') {
    header("Location: index.php");
    exit;
}

// معالجة البيانات عند إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $qualification = $_POST['qualification'];
    $specialization = $_POST['specialization'];
    $skills = $_POST['skills'];
    $location = $_POST['location'];

    // معالجة رفع السيرة الذاتية
    $cv_file = $_FILES['cv']['name'];
    $cv_tmp = $_FILES['cv']['tmp_name'];
    $cv_path = 'downloads/' . basename($cv_file);

    // التأكد من رفع الملف
    if (move_uploaded_file($cv_tmp, $cv_path)) {
        try {
            // إدخال البيانات إلى قاعدة البيانات
            $stmt = $pdo->prepare("INSERT INTO cvs (name, qualification, specialization, skills, location, cv_file) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $qualification, $specialization, $skills, $location, $cv_file]);

            echo "<p>تم رفع السيرة الذاتية بنجاح!</p>";
        } catch (PDOException $e) {
            echo "خطأ في قاعدة البيانات: " . $e->getMessage();
        }
    } else {
        echo "<p>فشل في رفع السيرة الذاتية. حاول مرة أخرى.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>رفع السيرة الذاتية</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>نموذج الباحث عن عمل</h2>

<form action="seeker_form.php" method="POST" enctype="multipart/form-data">
    <label for="name">الاسم الكامل:</label>
    <input type="text" id="name" name="name" required>

    <label for="qualification">المؤهل العلمي:</label>
    <select id="qualification" name="qualification" required>
        <option value="bachelor">بكالوريوس</option>
        <option value="master">ماجستير</option>
        <option value="phd">دكتوراه</option>
        <option value="diploma">دبلوم</option>
    </select>

    <label for="specialization">التخصص:</label>
    <input type="text" id="specialization" name="specialization" required>

    <label for="skills">المهارات:</label>
    <input type="text" id="skills" name="skills" required>

    <label for="location">الموقع الجغرافي:</label>
    <input type="text" id="location" name="location" required>

    <label for="cv">رفع السيرة الذاتية (PDF فقط):</label>
    <input type="file" id="cv" name="cv" accept=".pdf" required>

    <button type="submit">رفع السيرة الذاتية</button>
</form>

</body>
</html>