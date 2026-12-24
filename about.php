<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'عن النادي';
$currentPage = 'about.php';

require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
  <h1>عن <?= e(CLUB_NAME) ?></h1>
  <p>نادي طلابي يهتم بتطوير مهارات البرمجة والعمل الجماعي عبر ورشات عملية ومشاريع تطبيقية خلال الفصل <?= e(CURRENT_SEMESTER) ?>.</p>

  <section>
    <h2>أهدافنا</h2>
    <ul>
      <li>تنظيم ورشات تدريبية في تطوير الويب وأساسيات البرمجة.</li>
      <li>تشجيع الطلبة على بناء مشاريع حقيقية واستخدام Git و GitHub.</li>
      <li>تجهيز فرق للمشاركة في الهاكاثونات والمسابقات البرمجية.</li>
    </ul>
  </section>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
