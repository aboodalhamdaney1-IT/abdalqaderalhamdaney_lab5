<?php
require_once __DIR__ . '/config/db.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row && $row['image']) {
        $file = __DIR__ . '/uploads/' . $row['image'];
        if (is_file($file)) unlink($file);
    }
    $del = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $del->execute([$id]);
    header("Location: products.php");
    exit;
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" __DIR__="rtl">
<head>
  <meta charset="UTF-8">
  <title>واجهة المنتجات</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>واجهة المنتجات</h2>
  <p><a href="add_product.php">إضافة منتج</a> | <a href="dashboard.php">لوحة التحكم</a></p>
  <div style="display:flex; flex-wrap:wrap; gap:16px;">
    <?php foreach ($products as $p): ?>
      <div style="border:1px solid #ccc; padding:12px; width:200px; text-align:center;">
        <?php if ($p['image']): ?>
          <img src="uploads/<?= htmlspecialchars($p['image']) ?>" width="150" height="120" style="object-fit:cover;"><br>
        <?php endif; ?>
        <h4><?= htmlspecialchars($p['name']) ?></h4>
        <p>المتبقي: <?= htmlspecialchars($p['remaining']) ?></p>
        <a href="edit_product.php?id=<?= (int)$p['id'] ?>">تعديل</a>
        <form method="POST" style="display:inline;" onsubmit="return confirm('حذف المنتج؟');">
          <input type="hidden" name="delete_id" value="<?= (int)$p['id'] ?>">
          <button type="submit" style="background:#c0392b; color:#fff;">حذف</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</body>
</html>