<?php
require_once __DIR__ . '/config/db.php';
require_admin();

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $discount = (float)($_POST['discount'] ?? 0);
    $remaining = max(0, $price - $discount);

    $imageName = null;
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (in_array($ext, $allowed, true)) {
            $imageName = uniqid('prod_', true) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/uploads/' . $imageName);
        }
    }

    if ($name !== '' && $price >= 0) {
        $stmt = $pdo->prepare("INSERT INTO products (name, price, discount, remaining, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $price, $discount, $remaining, $imageName]);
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
  <title>واجهة إضافة منتج</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>واجهة إضافة منتج</h2>
  <?php if ($error): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="POST" enctype="multipart/form-data">
    <label>اسم المنتج:</label><br>
    <input type="text" name="name" required><br><br>
    <label>سعر المنتج:</label><br>
    <input type="number" step="0.01" name="price" id="price" required><br><br>
    <label>كوبون الخصم:</label><br>
    <input type="number" step="0.01" name="discount" id="discount" value="0" required><br><br>
    <label>المبلغ المتبقي:</label><br>
    <input type="number" step="0.01" id="remaining" readonly value="0"><br><br>
    <label>صورة المنتج:</label><br>
    <input type="file" name="image" accept="image/*"><br><br>
    <button type="submit">حفظ</button>
  </form>
  <script>
    const p = document.getElementById('price');
    const d = document.getElementById('discount');
    const r = document.getElementById('remaining');
    function calc() { r.value = Math.max(0, (parseFloat(p.value)  0) - (parseFloat(d.value)  0)).toFixed(2); }
    p.addEventListener('input', calc); d.addEventListener('input', calc);
  </script>
  <p><a href="dashboard.php">العودة للوحة التحكم</a></p>
</body>
</html>