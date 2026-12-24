DROP DATABASE IF EXISTS club;
CREATE DATABASE club CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE club;

CREATE TABLE workshops (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(20) NOT NULL UNIQUE,
  title VARCHAR(150) NOT NULL,
  level ENUM('beginner', 'intermediate', 'all') NOT NULL,
  day_of_week ENUM('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday') NOT NULL,
  start_time TIME NOT NULL,
  instructor VARCHAR(100) NOT NULL,
  room VARCHAR(80) NOT NULL,
  hours TINYINT NOT NULL,
  sessions TINYINT NOT NULL DEFAULT 2,
  capacity INT NOT NULL DEFAULT 30,
  description TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_level (level)
);

CREATE TABLE members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  student_id CHAR(9) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(30) DEFAULT NULL,
  birth_date DATE DEFAULT NULL,
  major VARCHAR(30) NOT NULL,
  year TINYINT NOT NULL DEFAULT 1 CHECK (year BETWEEN 1 AND 4),
  fav_lang VARCHAR(60) DEFAULT NULL,
  github VARCHAR(255) DEFAULT NULL,
  hours TINYINT NOT NULL DEFAULT 6,
  team_size TINYINT NOT NULL DEFAULT 3,
  badge_color VARCHAR(20) NOT NULL DEFAULT '#1e3a8a',
  reason TEXT DEFAULT NULL,
  avatar VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE registrations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  member_id INT NOT NULL,
  workshop_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_member_workshop (member_id, workshop_id),
  FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
  FOREIGN KEY (workshop_id) REFERENCES workshops(id) ON DELETE CASCADE
);

INSERT INTO workshops (slug, title, level, day_of_week, start_time, instructor, room, hours, sessions, capacity, description) VALUES
('html-css', 'أساسيات HTML و CSS', 'beginner', 'Thursday', '16:00:00', 'أ. سامر حسن', 'مختبر 1', 6, 2, 30, NULL),
('layout', 'تخطيط الصفحات بـ Flexbox و Grid', 'intermediate', 'Saturday', '14:00:00', 'م. دانا خالد', 'مختبر 2', 8, 2, 30, NULL),
('git', 'أساسيات Git و GitHub', 'all', 'Monday', '17:00:00', 'أ. رامي سعيد', 'مختبر 1', 4, 2, 30, NULL),
('js', 'مقدمة في جافا سكريبت', 'beginner', 'Tuesday', '16:00:00', 'م. نور الدين', 'مختبر 3', 8, 2, 30, NULL),
('ui', 'بناء واجهات تفاعلية', 'intermediate', 'Wednesday', '15:00:00', 'أ. هدى محمود', 'مختبر 2', 6, 2, 30, NULL),
('team', 'العمل الجماعي وبناء المشاريع', 'all', 'Thursday', '18:00:00', 'فريق النادي', 'القاعة الرئيسية', 5, 2, 30, NULL);

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
