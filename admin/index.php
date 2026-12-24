<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$flash = $_SESSION['admin_flash'] ?? '';
unset($_SESSION['admin_flash']);

$workshops = $pdo->query('
    SELECT w.id, w.slug, w.title, w.level, w.day_of_week, w.start_time, w.instructor, w.room, w.hours, w.capacity,
           COUNT(r.id) AS registered_count
    FROM workshops w
    LEFT JOIN registrations r ON r.workshop_id = w.id
    GROUP BY w.id
    ORDER BY w.id ASC
')->fetchAll();

$membersCount = (int) $pdo->query('SELECT COUNT(*) FROM members')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>لوحة الإدارة | <?= e(CLUB_NAME) ?></title>
  <link rel="stylesheet" href="../css/style.css">
  <script src="../js/theme.js"></script>
  <script src="../js/main.js" defer></script>
</head>
<body>
  <header>
    <h1>لوحة إدارة الورشات</h1>
    <div>
      <span>مرحباً، <?= e($_SESSION['admin_username'] ?? 'مشرف') ?></span>
      <a href="workshop_form.php">إضافة ورشة</a>
      <a href="logout.php">خروج</a>
    </div>
  </header>

  <main id="main">
    <?php if ($flash !== ''): ?>
      <p class="notice"><?= e($flash) ?></p>
    <?php endif; ?>

    <p>عدد الأعضاء المسجلين: <strong><?= $membersCount ?></strong> | عدد الورشات: <strong><?= count($workshops) ?></strong></p>

    <table>
      <thead>
        <tr>
          <th>العنوان</th>
          <th>المستوى</th>
          <th>اليوم</th>
          <th>الوقت</th>
          <th>المدرب</th>
          <th>القاعة</th>
          <th>المسجلون</th>
          <th>إجراءات</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($workshops as $w): ?>
          <tr>
            <td><?= e($w['title']) ?></td>
            <td><?= e($w['level']) ?></td>
            <td><?= e($w['day_of_week']) ?></td>
            <td><?= e(substr((string) $w['start_time'], 0, 5)) ?></td>
            <td><?= e($w['instructor']) ?></td>
            <td><?= e($w['room']) ?></td>
            <td><?= (int) $w['registered_count'] ?> / <?= (int) $w['capacity'] ?></td>
            <td>
              <a href="workshop_form.php?id=<?= (int) $w['id'] ?>">تعديل</a>
              <a href="delete_confirm.php?id=<?= (int) $w['id'] ?>">حذف</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</body>
</html>
