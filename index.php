<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'الرئيسية';
$currentPage = 'index.php';

$workshops = $pdo->query('
    SELECT id, slug, title, level, day_of_week, start_time, instructor, room, hours
    FROM workshops
    ORDER BY id ASC
    LIMIT 3
')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
  <section>
    <h1><?= e(CLUB_NAME) ?></h1>
    <p>الفصل الدراسي: <?= e(CURRENT_SEMESTER) ?></p>
    <a href="register.php">سجّل الآن في النادي</a>
    <a href="workshops.php">استعرض الورشات</a>
  </section>

  <section>
    <h2>أبرز الورشات</h2>
    <?php foreach ($workshops as $w): ?>
      <article>
        <h3><?= e($w['title']) ?></h3>
        <p>المستوى: <?= e($w['level']) ?></p>
        <p><?= e($w['day_of_week']) ?> - <?= e(substr((string) $w['start_time'], 0, 5)) ?></p>
        <p>المدرب: <?= e($w['instructor']) ?> | القاعة: <?= e($w['room']) ?></p>
      </article>
    <?php endforeach; ?>
  </section>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
