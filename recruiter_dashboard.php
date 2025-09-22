<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'recruiter') {
    // إذا لم يكن المستخدم مسؤول توظيف، نعيد توجيهه إلى صفحة تسجيل الدخول
    header('Location: login.php');
    exit();
}
?>
<!-- نموذج البحث -->
<section>
    <form method="POST" action="">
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
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // استعلام قاعدة البيانات بناءً على المدخلات
        $qualification = $_POST['qualification'];
        $specialization = $_POST['specialization'];
        $skills = $_POST['skills'];
        $location = $_POST['location'];

        $sql = "SELECT * FROM cvs WHERE qualification LIKE ? AND specialization LIKE ? AND skills LIKE ? AND location LIKE ?";
        $stmt = $conn->prepare($sql);
        $search_term = "%{$qualification}%";
        $stmt->bind_param("ssss", $search_term, $specialization, $skills, $location);
        $stmt->execute();
        $results = $stmt->get_result();

        if ($results->num_rows > 0) {
            while ($cv = $results->fetch_assoc()) {
                echo "<div style='background-color: #fff; padding: 1.5rem; margin-bottom: 1rem; border-radius: 8px;'>
                        <p><strong>الاسم:</strong> " . htmlspecialchars($cv['name']) . "</p>
                        <p><strong>المؤهل:</strong> " . htmlspecialchars($cv['qualification']) . "</p>
                        <p><strong>التخصص:</strong> " . htmlspecialchars($cv['specialization']) . "</p>
                        <p><strong>المهارات:</strong> " . htmlspecialchars($cv['skills']) . "</p>
                        <p><strong>الموقع:</strong> " . htmlspecialchars($cv['location']) . "</p>
                        <a href='downloads/" . htmlspecialchars($cv['cv_file_path']) . "' download>تحميل السيرة الذاتية</a>
                    </div>";
            }
        } else {
            echo "<p>لا توجد نتائج مطابقة.</p>";
        }
        $stmt->close();
    }
    ?>
</section>