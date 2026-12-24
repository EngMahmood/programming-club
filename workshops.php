<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'الورشات';
$currentPage = 'workshops.php';

$level = $_GET['level'] ?? 'all';
$allowedLevels = ['beginner', 'intermediate', 'all'];
if (!in_array($level, $allowedLevels, true)) {
    $level = 'all';
}

if ($level === 'all') {
    $stmt = $pdo->query('
        SELECT id, slug, title, level, day_of_week, start_time, instructor, room, hours, sessions, capacity, description
        FROM workshops
        ORDER BY id ASC
    ');
    $workshops = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare('
        SELECT id, slug, title, level, day_of_week, start_time, instructor, room, hours, sessions, capacity, description
        FROM workshops
        WHERE level = :level
        ORDER BY id ASC
    ');
    $stmt->execute([':level' => $level]);
    $workshops = $stmt->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
  <h1>الورشات التدريبية</h1>

  <form method="get" action="workshops.php">
    <label for="level">تصفية حسب المستوى:</label>
    <select id="level" name="level">
      <option value="all"<?= selected($level, 'all') ?>>الكل</option>
      <option value="beginner"<?= selected($level, 'beginner') ?>>مبتدئ</option>
      <option value="intermediate"<?= selected($level, 'intermediate') ?>>متوسط</option>
    </select>
    <button type="submit">تطبيق</button>
  </form>

  <?php if (empty($workshops)): ?>
    <p>لا توجد ورشات مطابقة لهذا المستوى.</p>
  <?php else: ?>
    <?php foreach ($workshops as $w): ?>
      <article>
        <h2><?= e($w['title']) ?></h2>
        <p>المستوى: <?= e($w['level']) ?></p>
        <p>الموعد: <?= e($w['day_of_week']) ?> الساعة <?= e(substr((string) $w['start_time'], 0, 5)) ?></p>
        <p>المدرب: <?= e($w['instructor']) ?> | القاعة: <?= e($w['room']) ?></p>
        <p>المدة: <?= (int) $w['hours'] ?> ساعات (<?= (int) $w['sessions'] ?> جلسات) | السعة: <?= (int) $w['capacity'] ?></p>
        <?php if (!empty($w['description'])): ?>
          <p><?= e($w['description']) ?></p>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
