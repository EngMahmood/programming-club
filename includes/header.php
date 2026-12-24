<?php
$pageTitle = $pageTitle ?? CLUB_NAME;
$currentPage = $currentPage ?? 'index.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> | <?= e(CLUB_NAME) ?></title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/animations.css">
  <script src="js/theme.js"></script>
  <script src="js/main.js" defer></script>
</head>
<body>
  <a href="#main" class="skip-link">تخطى إلى المحتوى الرئيسي</a>

  <header id="top">
    <a href="index.php">
      <img src="images/logo.png" alt="شعار النادي" width="80" height="80">
      <span><?= e(CLUB_NAME) ?></span>
    </a>

    <nav id="main-nav" aria-label="القائمة الرئيسية">
      <ul>
        <?php foreach ($navLinks as $file => $label): ?>
          <li>
            <a href="<?= e($file) ?>"<?= $currentPage === $file ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="header-controls">
      <button type="button" id="theme-toggle" aria-pressed="false" aria-label="تبديل الوضع الداكن">
        <span class="icon-moon">🌙</span>
        <span class="icon-sun">☀️</span>
      </button>
      <button type="button" id="menu-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="القائمة">☰</button>
    </div>
  </header>
