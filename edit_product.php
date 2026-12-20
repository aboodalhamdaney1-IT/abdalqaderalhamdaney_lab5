<?php
require_once __DIR__ . '/config/db.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt =$pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product =$stmt->fetch();
if (!$product) {
    die("المنتج غير موجود.");
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {$name = trim($_POST['name'] ?? '');$price = (float)($_POST['price'] ?? 0);$discount = (float)($_POST['discount'] ?? 0);$remaining = max(0, $price -$discount);
    $imageName =$product['image'];

    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {$ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));$allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (in_array($ext,$allowed, true)) {
            $newImageName = uniqid('prod_', true) . '.' .$ext;
            $targetPath = __DIR__ . '/uploads/' .$newImageName;
            if (move_uploaded_file($_FILES['image']['tmp_name'],$targetPath)) {
                if ($product['image']) {
                    $oldFile = __DIR__ . '/uploads/' .$product['image'];
                    if (is_file($oldFile)) {
                        unlink($oldFile);
                    }
                }
                $imageName =$newImageName;
            }
        }
    }

    if ($name !== '' &&$price >= 0) {
        $upd =$pdo->prepare("UPDATE products SET name=?, price=?, discount=?, remaining=?, image=? WHERE id=?");
        $upd->execute([$name,$price, $discount,$remaining, $imageName,$id]);
        header("Location: products.php");
        exit;
    } else {
        $error = "تحقق من بيانات المنتج.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" __DIR__="rtl">
<head>
  <meta charset="UTF-8">
  <title>واجهة تعديل المنتجات</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>واجهة تعديل المنتجات</h2>
  <?php if ($error): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="POST" enctype="multipart/form-data">
    <label>اسم المنتج:</label><br>
    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required><br><br>

    <label>سعر المنتج:</label><br>
    <input type="number" step="0.01" name="price" id="price" value="<?= htmlspecialchars($product['price']) ?>" required><br><br>

    <label>كوبون الخصم:</label><br>
    <input type="number" step="0.01" name="discount" id="discount" value="<?= htmlspecialchars($product['discount']) ?>" required><br><br>

    <label>المبلغ المتبقي:</label><br>
    <input type="number" step="0.01" id="remaining" readonly value="<?= htmlspecialchars($product['remaining']) ?>"><br><br>

    <?php if ($product['image']): ?>
      <label>الصورة الحالية:</label><br>
      <img src="uploads/<?= htmlspecialchars($product['image']) ?>" width="120" height="95" style="object-fit:cover;"><br><br>
    <?php endif; ?>

    <label>تغيير صورة المنتج (اختياري):</label><br>
    <input type="file" name="image" accept="image/*"><br><br>

    <button type="submit">تحديث</button>
  </form>

  <script>
    const p = document.getElementById('price');
    const d = document.getElementById('discount');
    const r = document.getElementById('remaining');
    function calc() {
      r.value = Math.max(0, (parseFloat(p.value)  0) - (parseFloat(d.value)  0)).toFixed(2);
    }
    p.addEventListener('input', calc);
    d.addEventListener('input', calc);