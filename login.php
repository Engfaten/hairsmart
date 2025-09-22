<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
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
    <h1>Login</h1>

    <?php if(isset($_GET['err']) && $_GET['err']==='invalid'): ?>
      <div style="color:#b00020;margin-bottom:8px">Incorrect email or password</div>
    <?php elseif(isset($_GET['ok']) && $_GET['ok']==='registered'): ?>
      <div style="color:#1b5e20;margin-bottom:8px">Account created, login now</div>
    <?php endif; ?>

    <form method="post" action="login_process.php">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>

      <button type="submit">Login</button>
    </form>

    <p>You don't have an account?<a href="register.php">Create an account</a></p>
  </div>
</body>
</html>