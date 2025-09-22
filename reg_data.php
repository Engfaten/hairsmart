<?php
session_start();
require_once 'connect.php'; // يوفر $conn (MySQLi)

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? '';

// عدّلي القيم حسب جدولك (عندك users بأدوار hr و job_seeker)
if (!in_array($role, ['hr', 'job_seeker'], true)) {
    header('Location: register.php?err=role'); exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
    header('Location: register.php?err=invalid'); exit;
}

// هل البريد موجود؟
$chk = $conn->prepare("SELECT 1 FROM users WHERE email = ? LIMIT 1");
$chk->bind_param('s', $email);
$chk->execute();
$exists = $chk->get_result()->fetch_row();
if ($exists) { header('Location: register.php?err=exists'); exit; }

// خزّني الهاش داخل عمود password
$hash = password_hash($password, PASSWORD_DEFAULT);

$ins = $conn->prepare("INSERT INTO users (email, password, role) VALUES (?,?,?)");
$ins->bind_param('sss', $email, $hash, $role);
$ins->execute();

header('Location: login.php?ok=registered');
exit;