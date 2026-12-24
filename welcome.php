<?php
session_start();
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'أهلاً بك';
$currentPage = 'register.php';

$firstName = $_SESSION['welcome_name'] ?? null;
$memberId = $_SESSION['welcome_id'] ?? null;
$workshopsCount = $_SESSION['welcome_workshops'] ?? 0;

unset($_SESSION['welcome_name'], $_SESSION['welcome_id'], $_SESSION['welcome_workshops']);

require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
  <?php if ($firstName !== null): ?>
    <h1>أهلاً بك يا <?= e($firstName) ?>!</h1>
    <p>تم تسجيلك بنجاح في <?= e(CLUB_NAME) ?>.</p>
    <p>رقم العضوية الخاص بك: <strong><?= (int) $memberId ?></strong></p>
    <p>عدد الورشات المختارة: <strong><?= (int) $workshopsCount ?></strong></p>
  <?php else: ?>
    <h1>تمت العملية</h1>
    <p>يمكنك تصفح الورشات المتاحة أو العودة إلى نموذج التسجيل.</p>
  <?php endif; ?>

  <a href="workshops.php">استعرض الورشات</a>
  <a href="index.php">العودة للرئيسية</a>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
