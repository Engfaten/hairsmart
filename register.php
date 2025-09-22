<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>إنشاء حساب</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .auth-card{max-width:420px;margin:48px auto;background:#fff;padding:24px;border:1px solid #e6e6e6;border-radius:10px}
    .auth-card h1{margin:0 0 16px;font-size:22px;color:#333}
    .auth-card label{display:block;margin:12px 0 6px;font-weight:600}
    .auth-card input,.auth-card select{width:100%;padding:12px;border:1px solid #d9d9d9;border-radius:8px}
    .auth-card button{width:100%;padding:12px;margin-top:16px;border:0;border-radius:8px;font-weight:700;cursor:pointer;background:#2fbf49;color:#fff}
    .auth-card p{margin-top:12px;color:#666}
    .auth-card a{color:#2fbf49;text-decoration:none}
  </style>
</head>
<body>
  <div class="auth-card">
    <h1>إنشاء حساب</h1>

    <?php if(isset($_GET['err'])): ?>
      <div style="color:#b00020;margin-bottom:8px">تأكد من صحة البيانات وعدم تكرار الإيميل8/div>
    <?php endif; ?>

    <form method="post" action="reg_data.php">
      <label for="email">email</label>
      <input type="email" id="email" name="email" required>

      <label for="password">كلمة المرور</label>
      <input type="password" id="password" name="password" minlength="6" required>

      <label for="role">الصلاحية</label>
      <select id="role" name="role" required>
        <option value="hr">مسؤول توظيف</option>
        <option value="job_seeker">باحث عن وظيفة</option>
      </select>

      <button type="submit">إنشاء الحساب</button>
    </form>

    <p>عندك حساب؟ <a href="login.php">تسجيل الدخول</a></p>
  </div>
    </body>
</html>