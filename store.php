<?php
require_once __DIR__ . '/config/db.php';
require_login();
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" __DIR__="rtl">
<head>
  <meta charset="UTF-8">
  <title>واجهة عرض منتجات المحل</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>واجهة عرض منتجات المحل</h2>
  <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
    <p><a href="dashboard.php">لوحة التحكم</a></p>
  <?php endif; ?>
  <p><a href="logout.php">تسجيل خروج</a></p>
  <table border="1" cellpadding="8" cellspacing="0">
    <thead>
      <tr>
        <th>اسم المنتج</th>
        <th>سعر المنتج</th>
        <th>كوبون الخصم</th>
        <th>المبلغ المتبقي</th>
        <th>صورة المنتج</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><?= htmlspecialchars($p['name']) ?></td>
          <td><?= htmlspecialchars($p['price']) ?></td>
          <td><?= htmlspecialchars($p['discount']) ?></td>
          <td><?= htmlspecialchars($p['remaining']) ?></td>
          <td>
            <?php if ($p['image']): ?>
              <img src="uploads/<?= htmlspecialchars($p['image']) ?>" width="70" height="55" style="object-fit:cover;">
            <?php else: ?>
              صورة
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>