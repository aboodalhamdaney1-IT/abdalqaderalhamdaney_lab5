<?php
require_once __DIR__ . '/config/db.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = ($_POST['role'] ?? 'enduser') === 'admin' ? 'admin' : 'enduser';

    if ($username !== '' && $password !== '') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->execute([$username, $hash, $role]);
            $message = "تم إنشاء الحساب بنجاح بنوع: $role";
        } catch (PDOException $e) {
            $message = "اسم المستخدم مستخدم مسبقاً.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>إدارة المستخدمين</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>إدارة المستخدمين</h2>
  <?php if ($message): ?><p><?= htmlspecialchars($message) ?></p><?php endif; ?>
  <form method="POST">
    <label>اسم المستخدم:</label><br>
    <input type="text" name="username" required><br><br>
    <label>كلمة السر:</label><br>
    <input type="password" name="password" required><br><br>
    <label>نوع الحساب:</label><br>
    <select name="role" size="2">
      <option value="admin">admin</option>
      <option value="enduser" selected>enduser</option>
    </select><br><br>
    <button type="submit">حفظ</button>
  </form>
  <p><a href="index.php">العودة لتسجيل الدخول</a></p>
</body>
</html>
