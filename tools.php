<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'الأدوات';
$currentPage = 'tools.php';

require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
  <h1>أدوات المبرمجين</h1>
  <p>صفحة مخصصة للأدوات المساعدة والحاسبة البرمجية.</p>

  <section id="calculator-section">
    <h2>حاسبة النادي</h2>
    <div id="calculator-app"></div>
  </section>
</main>
<script src="js/calculator.js" defer></script>
<?php
require_once __DIR__ . '/includes/footer.php';
