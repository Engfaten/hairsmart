<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'connect.php'; // يوفر $conn (MySQLi)

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
  header('Location: login.php?err=invalid'); exit;
}

$stmt = $conn->prepare("SELECT id, email, password, role FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || !password_verify($password, $user['password'])) {
  header('Location: login.php?err=invalid'); exit;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['email']   = $user['email'];
$_SESSION['role']    = $user['role'];

header('Location: ' . ($user['role'] === 'hr' ? 'hr_dashboard.php' : 'seeker_form.php'));
exit;