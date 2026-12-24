<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, title, day_of_week, start_time, room FROM workshops WHERE id = ?');
$stmt->execute([$id]);
$workshop = $stmt->fetch();

if (!$workshop) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $error = 'طلب غير صالح.';
    } else {
        $del = $pdo->prepare('DELETE FROM workshops WHERE id = ?');
        $del->execute([$id]);
        $_SESSION['admin_flash'] = 'تم حذف الورشة بنجاح.';
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تأكيد الحذف | <?= e(CLUB_NAME) ?></title>
  <link rel="stylesheet" href="../css/style.css">
  <script src="../js/theme.js"></script>
  <script src="../js/main.js" defer></script>
</head>
<body>
  <main id="main">
    <h1>تأكيد حذف الورشة</h1>
    <p>هل أنت متأكد من حذف الورشة: <strong><?= e($workshop['title']) ?></strong>؟</p>
    <p><?= e($workshop['day_of_week']) ?> - <?= e(substr((string) $workshop['start_time'], 0, 5)) ?> - <?= e($workshop['room']) ?></p>

    <?php if ($error !== ''): ?>
      <p class="error-msg"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
      <button type="submit">نعم، احذف</button>
      <a href="index.php">إلغاء</a>
    </form>
  </main>
</body>
</html>
