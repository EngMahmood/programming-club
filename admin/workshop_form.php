<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
$levels = ['beginner', 'intermediate', 'all'];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$isEdit = $id !== null && $id !== false && $id > 0;

$workshop = [
    'slug' => '',
    'title' => '',
    'level' => 'beginner',
    'day_of_week' => 'Sunday',
    'start_time' => '16:00',
    'instructor' => '',
    'room' => '',
    'hours' => 4,
    'sessions' => 2,
    'capacity' => 30,
    'description' => '',
];

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM workshops WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        header('Location: index.php');
        exit;
    }
    $workshop = $row;
    $workshop['start_time'] = substr((string) $workshop['start_time'], 0, 5);
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $errors['form'] = 'طلب غير صالح.';
    }

    $workshop['slug'] = trim($_POST['slug'] ?? '');
    $workshop['title'] = trim($_POST['title'] ?? '');
    $workshop['level'] = $_POST['level'] ?? 'beginner';
    $workshop['day_of_week'] = $_POST['day_of_week'] ?? 'Sunday';
    $workshop['start_time'] = trim($_POST['start_time'] ?? '16:00');
    $workshop['instructor'] = trim($_POST['instructor'] ?? '');
    $workshop['room'] = trim($_POST['room'] ?? '');
    $workshop['hours'] = (int) ($_POST['hours'] ?? 0);
    $workshop['sessions'] = (int) ($_POST['sessions'] ?? 2);
    $workshop['capacity'] = (int) ($_POST['capacity'] ?? 30);
    $workshop['description'] = trim($_POST['description'] ?? '');

    if ($workshop['slug'] === '' || !preg_match('/^[a-z0-9-]+$/', $workshop['slug'])) {
        $errors['slug'] = 'المعرّف يجب أن يحتوي أحرفاً إنجليزية صغيرة أو أرقاماً أو شرطة.';
    }
    if ($workshop['title'] === '') {
        $errors['title'] = 'العنوان مطلوب.';
    }
    if (!in_array($workshop['level'], $levels, true)) {
        $errors['level'] = 'مستوى غير صالح.';
    }
    if (!in_array($workshop['day_of_week'], $days, true)) {
        $errors['day_of_week'] = 'يوم غير صالح.';
    }
    if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $workshop['start_time'])) {
        $errors['start_time'] = 'صيغة الوقت غير صحيحة.';
    }
    if ($workshop['instructor'] === '') {
        $errors['instructor'] = 'اسم المدرب مطلوب.';
    }
    if ($workshop['room'] === '') {
        $errors['room'] = 'اسم القاعة مطلوب.';
    }
    if ($workshop['hours'] < 1 || $workshop['capacity'] < 1) {
        $errors['hours'] = 'الساعات والسعة يجب أن تكون أكبر من صفر.';
    }

    if (empty($errors)) {
        $timeValue = strlen($workshop['start_time']) === 5 ? $workshop['start_time'] . ':00' : $workshop['start_time'];

        if ($isEdit) {
            $stmt = $pdo->prepare('
                UPDATE workshops
                SET slug = :slug, title = :title, level = :level, day_of_week = :day_of_week,
                    start_time = :start_time, instructor = :instructor, room = :room,
                    hours = :hours, sessions = :sessions, capacity = :capacity, description = :description
                WHERE id = :id
            ');
            $stmt->execute([
                ':slug' => $workshop['slug'],
                ':title' => $workshop['title'],
                ':level' => $workshop['level'],
                ':day_of_week' => $workshop['day_of_week'],
                ':start_time' => $timeValue,
                ':instructor' => $workshop['instructor'],
                ':room' => $workshop['room'],
                ':hours' => $workshop['hours'],
                ':sessions' => max(1, $workshop['sessions']),
                ':capacity' => $workshop['capacity'],
                ':description' => $workshop['description'] !== '' ? $workshop['description'] : null,
                ':id' => $id,
            ]);
            $_SESSION['admin_flash'] = 'تم تحديث الورشة بنجاح.';
        } else {
            $stmt = $pdo->prepare('
                INSERT INTO workshops (slug, title, level, day_of_week, start_time, instructor, room, hours, sessions, capacity, description)
                VALUES (:slug, :title, :level, :day_of_week, :start_time, :instructor, :room, :hours, :sessions, :capacity, :description)
            ');
            $stmt->execute([
                ':slug' => $workshop['slug'],
                ':title' => $workshop['title'],
                ':level' => $workshop['level'],
                ':day_of_week' => $workshop['day_of_week'],
                ':start_time' => $timeValue,
                ':instructor' => $workshop['instructor'],
                ':room' => $workshop['room'],
                ':hours' => $workshop['hours'],
                ':sessions' => max(1, $workshop['sessions']),
                ':capacity' => $workshop['capacity'],
                ':description' => $workshop['description'] !== '' ? $workshop['description'] : null,
            ]);
            $_SESSION['admin_flash'] = 'تمت إضافة الورشة بنجاح.';
        }

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $isEdit ? 'تعديل ورشة' : 'إضافة ورشة' ?> | <?= e(CLUB_NAME) ?></title>
  <link rel="stylesheet" href="../css/style.css">
  <script src="../js/theme.js"></script>
  <script src="../js/main.js" defer></script>
</head>
<body>
  <main id="main">
    <h1><?= $isEdit ? 'تعديل ورشة' : 'إضافة ورشة جديدة' ?></h1>
    <a href="index.php">العودة للوحة الإدارة</a>

    <?php if (!empty($errors['form'])): ?>
      <p class="error-msg"><?= e($errors['form']) ?></p>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

      <div>
        <label for="slug">المعرّف (slug)</label>
        <input type="text" id="slug" name="slug" value="<?= e($workshop['slug']) ?>" required>
        <?= fieldError('slug', $errors) ?>
      </div>

      <div>
        <label for="title">العنوان</label>
        <input type="text" id="title" name="title" value="<?= e($workshop['title']) ?>" required>
        <?= fieldError('title', $errors) ?>
      </div>

      <div>
        <label for="level">المستوى</label>
        <select id="level" name="level">
          <?php foreach ($levels as $lvl): ?>
            <option value="<?= e($lvl) ?>"<?= selected($workshop['level'], $lvl) ?>><?= e($lvl) ?></option>
          <?php endforeach; ?>
        </select>
        <?= fieldError('level', $errors) ?>
      </div>

      <div>
        <label for="day_of_week">اليوم</label>
        <select id="day_of_week" name="day_of_week">
          <?php foreach ($days as $day): ?>
            <option value="<?= e($day) ?>"<?= selected($workshop['day_of_week'], $day) ?>><?= e($day) ?></option>
          <?php endforeach; ?>
        </select>
        <?= fieldError('day_of_week', $errors) ?>
      </div>

      <div>
        <label for="start_time">وقت البدء</label>
        <input type="time" id="start_time" name="start_time" value="<?= e($workshop['start_time']) ?>" required>
        <?= fieldError('start_time', $errors) ?>
      </div>

      <div>
        <label for="instructor">المدرب</label>
        <input type="text" id="instructor" name="instructor" value="<?= e($workshop['instructor']) ?>" required>
        <?= fieldError('instructor', $errors) ?>
      </div>

      <div>
        <label for="room">القاعة</label>
        <input type="text" id="room" name="room" value="<?= e($workshop['room']) ?>" required>
        <?= fieldError('room', $errors) ?>
      </div>

      <div>
        <label for="hours">عدد الساعات</label>
        <input type="number" id="hours" name="hours" min="1" value="<?= (int) $workshop['hours'] ?>" required>
        <?= fieldError('hours', $errors) ?>
      </div>

      <div>
        <label for="sessions">عدد الجلسات</label>
        <input type="number" id="sessions" name="sessions" min="1" value="<?= (int) $workshop['sessions'] ?>">
      </div>

      <div>
        <label for="capacity">السعة</label>
        <input type="number" id="capacity" name="capacity" min="1" value="<?= (int) $workshop['capacity'] ?>" required>
      </div>

      <div>
        <label for="description">الوصف</label>
        <textarea id="description" name="description" rows="4"><?= e($workshop['description'] ?? '') ?></textarea>
      </div>

      <button type="submit"><?= $isEdit ? 'حفظ التعديلات' : 'إضافة الورشة' ?></button>
    </form>
  </main>
</body>
</html>
