<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'الأخبار';
$currentPage = 'news.php';

require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
  <h1>أخبار النادي</h1>

  <article>
    <h2>انطلاق التسجيل للورشات الفصلية</h2>
    <p>بدأ التسجيل في ورشات الفصل <?= e(CURRENT_SEMESTER) ?>، يمكنك اختيار الورشات المناسبة لك من صفحة <a href="register.php">التسجيل</a>.</p>
  </article>

  <article>
    <h2>برنامج الهاكاثون القادم</h2>
    <p>تم نشر جدول الفعاليات والفرق المقترحة في صفحة <a href="hackathon.php">برنامج الهاكاثون</a>.</p>
  </article>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
