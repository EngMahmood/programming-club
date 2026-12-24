<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/registration.php';

$pageTitle = 'التسجيل';
$currentPage = 'register.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$availableWorkshops = $pdo->query('SELECT slug, title, day_of_week, start_time FROM workshops ORDER BY id ASC')->fetchAll();

$data = [
    'full_name' => '',
    'student_id' => '',
    'email' => '',
    'phone' => '',
    'birth_date' => '',
    'major' => '',
    'year' => '1',
    'fav_lang' => '',
    'github' => '',
    'hours' => '6',
    'team_size' => '3',
    'badge_color' => '#1e3a8a',
    'reason' => '',
    'workshops' => [],
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $errors['form'] = 'طلب غير صالح، أعد المحاولة.';
    }

    $data['full_name'] = trim($_POST['full_name'] ?? '');
    $data['student_id'] = trim($_POST['student_id'] ?? '');
    $data['email'] = trim($_POST['email'] ?? '');
    $data['phone'] = trim($_POST['phone'] ?? '');
    $data['birth_date'] = trim($_POST['birth_date'] ?? '');
    $data['major'] = trim($_POST['major'] ?? '');
    $data['year'] = trim($_POST['year'] ?? '1');
    $data['fav_lang'] = trim($_POST['fav_lang'] ?? '');
    $data['github'] = trim($_POST['github'] ?? '');
    $data['hours'] = trim($_POST['hours'] ?? '6');
    $data['team_size'] = trim($_POST['team_size'] ?? '3');
    $data['badge_color'] = trim($_POST['badge_color'] ?? '#1e3a8a');
    $data['reason'] = trim($_POST['reason'] ?? '');
    $data['workshops'] = isset($_POST['workshops']) && is_array($_POST['workshops']) ? $_POST['workshops'] : [];

    if ($data['full_name'] === '') {
        $errors['full_name'] = 'الاسم الكامل مطلوب.';
    }
    if (!preg_match('/^\d{9}$/', $data['student_id'])) {
        $errors['student_id'] = 'الرقم الجامعي يجب أن يتكون من 9 أرقام.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'البريد الإلكتروني غير صالح.';
    }
    if ($data['major'] === '') {
        $errors['major'] = 'يرجى اختيار التخصص.';
    }
    if (!in_array((int) $data['year'], [1, 2, 3, 4], true)) {
        $errors['year'] = 'السنة الدراسية غير صالحة.';
    }

    $avatarPath = null;
    if (!empty($_FILES['avatar']['name']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            $errors['avatar'] = 'يُسمح فقط بصور JPG أو PNG أو WEBP.';
        } elseif ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
            $errors['avatar'] = 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت.';
        } else {
            $uploadDir = __DIR__ . '/uploads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $fileName = 'avatar_' . bin2hex(random_bytes(8)) . '.' . $ext;
            $target = $uploadDir . '/' . $fileName;
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $target)) {
                $avatarPath = 'uploads/' . $fileName;
            } else {
                $errors['avatar'] = 'تعذر حفظ الصورة المرفوعة.';
            }
        }
    }

    if (empty($errors)) {
        try {
            $registration = new Registration($data, $avatarPath);
            $memberId = $registration->save($pdo);

            $_SESSION['welcome_name'] = $registration->firstName();
            $_SESSION['welcome_id'] = $memberId;
            $_SESSION['welcome_workshops'] = count($data['workshops']);

            header('Location: welcome.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors['form'] = 'الرقم الجامعي أو البريد الإلكتروني مسجل مسبقاً.';
            } else {
                $errors['form'] = 'حدث خطأ أثناء حفظ البيانات.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
  <h1>التسجيل في <?= e(CLUB_NAME) ?></h1>

  <?php if (!empty($errors['form'])): ?>
    <p class="error-msg"><?= e($errors['form']) ?></p>
  <?php endif; ?>

  <form method="post" action="register.php" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

    <div>
      <label for="full_name">الاسم الكامل</label>
      <input type="text" id="full_name" name="full_name" value="<?= e($data['full_name']) ?>"<?= invalidAttr('full_name', $errors) ?> required>
      <?= fieldError('full_name', $errors) ?>
    </div>

    <div>
      <label for="student_id">الرقم الجامعي (9 أرقام)</label>
      <input type="text" id="student_id" name="student_id" value="<?= e($data['student_id']) ?>"<?= invalidAttr('student_id', $errors) ?> required>
      <?= fieldError('student_id', $errors) ?>
    </div>

    <div>
      <label for="email">البريد الإلكتروني</label>
      <input type="email" id="email" name="email" value="<?= e($data['email']) ?>"<?= invalidAttr('email', $errors) ?> required>
      <?= fieldError('email', $errors) ?>
    </div>

    <div>
      <label for="phone">رقم الهاتف</label>
      <input type="tel" id="phone" name="phone" value="<?= e($data['phone']) ?>">
    </div>

    <div>
      <label for="birth_date">تاريخ الميلاد</label>
      <input type="date" id="birth_date" name="birth_date" value="<?= e($data['birth_date']) ?>">
    </div>

    <div>
      <label for="major">التخصص</label>
      <select id="major" name="major"<?= invalidAttr('major', $errors) ?> required>
        <option value="">-- اختر التخصص --</option>
        <?php foreach ($majors as $group => $items): ?>
          <optgroup label="<?= e($group) ?>">
            <?php foreach ($items as $code => $label): ?>
              <option value="<?= e($code) ?>"<?= selected($data['major'], $code) ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </optgroup>
        <?php endforeach; ?>
      </select>
      <?= fieldError('major', $errors) ?>
    </div>

    <div>
      <label for="year">السنة الدراسية</label>
      <select id="year" name="year" required>
        <?php foreach ($years as $num => $label): ?>
          <option value="<?= (int) $num ?>"<?= selected($data['year'], (string) $num) ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
      <?= fieldError('year', $errors) ?>
    </div>

    <div>
      <label for="fav_lang">لغة البرمجة المفضلة</label>
      <input type="text" id="fav_lang" name="fav_lang" value="<?= e($data['fav_lang']) ?>">
    </div>

    <div>
      <label for="github">رابط GitHub</label>
      <input type="url" id="github" name="github" value="<?= e($data['github']) ?>">
    </div>

    <div>
      <label for="hours">ساعات التفرغ الأسبوعية</label>
      <input type="number" id="hours" name="hours" min="1" max="40" value="<?= e($data['hours']) ?>">
    </div>

    <div>
      <label for="team_size">حجم الفريق المفضل</label>
      <input type="number" id="team_size" name="team_size" min="1" max="10" value="<?= e($data['team_size']) ?>">
    </div>

    <div>
      <label for="badge_color">لون البطاقة</label>
      <input type="color" id="badge_color" name="badge_color" value="<?= e($data['badge_color']) ?>">
    </div>

    <div>
      <label for="reason">سبب الانضمام</label>
      <textarea id="reason" name="reason" rows="3"><?= e($data['reason']) ?></textarea>
    </div>

    <div>
      <label for="avatar">صورة شخصية (اختياري)</label>
      <input type="file" id="avatar" name="avatar" accept=".jpg,.jpeg,.png,.webp">
      <?= fieldError('avatar', $errors) ?>
    </div>

    <fieldset>
      <legend>اختر الورشات التي ترغب بها</legend>
      <?php foreach ($availableWorkshops as $w): ?>
        <label>
          <input type="checkbox" name="workshops[]" value="<?= e($w['slug']) ?>"<?= checkedInArray($w['slug'], $data['workshops']) ?>>
          <?= e($w['title']) ?> (<?= e($w['day_of_week']) ?> - <?= e(substr((string) $w['start_time'], 0, 5)) ?>)
        </label><br>
      <?php endforeach; ?>
    </fieldset>

    <button type="submit">إرسال التسجيل</button>
  </form>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
