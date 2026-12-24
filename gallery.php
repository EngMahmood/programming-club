<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'المعرض';
$currentPage = 'gallery.php';

require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
  <h1>معرض الصور</h1>

  <section class="gallery-grid">
    <figure>
      <img src="images/workshop.jpg" alt="لقطة من إحدى ورشات النادي" width="400">
      <figcaption>جانب من الورشات العملية في المختبر</figcaption>
    </figure>
    <figure>
      <img src="images/logo.png" alt="شعار النادي" width="200">
      <figcaption>شعار <?= e(CLUB_NAME) ?></figcaption>
    </figure>
  </section>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
