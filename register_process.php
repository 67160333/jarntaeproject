<?php
require __DIR__ . '/config_mysqli.php';
require __DIR__ . '/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: register.php'); exit;
}
if (!csrf_check($_POST['csrf'] ?? '')) {
  $_SESSION['flash'] = 'Invalid request. Please try again.';
  header('Location: register.php'); exit;
}

$email = trim($_POST['email'] ?? '');
$display_name = trim($_POST['display_name'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if ($email === '' || $password === '' || $confirm === '') {
  $_SESSION['flash'] = 'กรุณากรอกข้อมูลให้ครบทุกช่อง';
  header('Location: register.php'); exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $_SESSION['flash'] = 'อีเมลไม่ถูกต้อง';
  header('Location: register.php'); exit;
}
if (strlen($password) < 6) {
  $_SESSION['flash'] = 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร';
  header('Location: register.php'); exit;
}
if ($password !== $confirm) {
  $_SESSION['flash'] = 'รหัสผ่านไม่ตรงกัน';
  header('Location: register.php'); exit;
}

try {
  // ตรวจอีเมลซ้ำ
  $stmt = $mysqli->prepare('SELECT id FROM users WHERE email = ?');
  $stmt->bind_param('s', $email);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows > 0) {
    $stmt->close();
    $_SESSION['flash'] = 'อีเมลนี้ถูกใช้งานแล้ว';
    header('Location: register.php'); exit;
  }
  $stmt->close();

  // แฮชรหัสผ่านและบันทึก
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $stmt2 = $mysqli->prepare('INSERT INTO users (email, display_name, password_hash) VALUES (?, ?, ?)');
  $stmt2->bind_param('sss', $email, $display_name, $hash);
  $stmt2->execute();
  $stmt2->close();

  $_SESSION['flash'] = 'สมัครสมาชิกสำเร็จ! เข้าสู่ระบบได้เลย';
  header('Location: login.php'); exit;

} catch (Throwable $e) {
  $_SESSION['flash'] = 'Server error. Please try again.';
  header('Location: register.php'); exit;
}