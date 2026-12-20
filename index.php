<?php
require_once __DIR__ . '/config/db.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: dashboard.php");
        } else {
            header("Location: store.php");
        }
        exit;
    } else {
        $error = "اسم المستخدم أو كلمة السر غير صحيحة.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" __DIR__="rtl">
<head>
  <meta charset="UTF-8">
  <title>تسجيل الدخول</title>
</head>
<body>
  <h2>تسجيل الدخول</h2>
  <?php if ($error): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="POST">
    <label>اسم المستخدم:</label><br>
    <input type="text" name="username" required><br><br>
    <label>كلمة السر:</label><br>
    <input type="password" name="password" required><br><br>
    <button type="submit">دخول</button>
  </form>
  <p><a href="register.php">إدارة المستخدمين / إنشاء حساب</a></p>
</body>
</html>
<link rel="stylesheet" href="style.css">