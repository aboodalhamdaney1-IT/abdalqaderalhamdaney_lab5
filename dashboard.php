<?php
require_once __DIR__ . '/config/db.php';
require_admin();
?>
<!DOCTYPE html>
<html lang="ar" __DIR__="rtl">
<head>
  <meta charset="UTF-8">
  <title>لوحة التحكم</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>لوحة التحكم</h2>
  <p>مرحباً، <?= htmlspecialchars($_SESSION['username']) ?></p>
  <ul>
    <li><a href="add_product.php">انقر لإضافة منتج</a></li>
    <li><a href="register.php">انقر لإدارة المستخدمين</a></li>
    <li><a href="products.php">انقر لعرض المنتجات</a></li>
    <li><a href="store.php">عرض منتجات المحل (جدول)</a></li>
  </ul>
  <a href="logout.php">تسجيل خروج</a>
</body>
</html>