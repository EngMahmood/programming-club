<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'برنامج الهاكاثون';
$currentPage = 'hackathon.php';

require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
  <h1>برنامج الهاكاثون</h1>
  <p>جدول الفعاليات والمحطات الرئيسية للهاكاثون الطلابي.</p>

  <ol>
    <li>الافتتاح وتوزيع الفرق وتوضيح التحديات.</li>
    <li>جلسات التطوير والعمل الجماعي مع المرشدين.</li>
    <li>العروض النهائية وتقييم المشاريع وإعلان النتائج.</li>
  </ol>

  <a href="register.php">سجّل للمشاركة</a>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
