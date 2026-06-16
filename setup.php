<?php
/**
 * SETEC Library — Database Setup
 * Run once at: http://localhost/setec-library/setup.php
 * DELETE this file after setup is complete.
 */

// ─── Configure your database here ───────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'setec_library');
// ────────────────────────────────────────────────────────────────────────────

$errors = [];
$success = [];

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . DB_NAME . "`");
    $success[] = "Database created.";

    // Users
    $pdo->exec("CREATE TABLE IF NOT EXISTS `users` (
        `id`         INT AUTO_INCREMENT PRIMARY KEY,
        `username`   VARCHAR(100) NOT NULL,
        `email`      VARCHAR(200) NOT NULL,
        `password`   VARCHAR(255) NOT NULL,
        `role`       ENUM('admin','user') NOT NULL DEFAULT 'user',
        `status`     ENUM('active','inactive') NOT NULL DEFAULT 'active',
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY `uk_username` (`username`),
        UNIQUE KEY `uk_email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "Table `users` ready.";

    // Categories
    $pdo->exec("CREATE TABLE IF NOT EXISTS `categories` (
        `id`         INT AUTO_INCREMENT PRIMARY KEY,
        `name_en`    VARCHAR(100) NOT NULL,
        `name_km`    VARCHAR(100) NOT NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "Table `categories` ready.";

    // Books
    $pdo->exec("CREATE TABLE IF NOT EXISTS `books` (
        `id`             INT AUTO_INCREMENT PRIMARY KEY,
        `title`          VARCHAR(500) NOT NULL,
        `author`         VARCHAR(255) NOT NULL,
        `category_id`    INT DEFAULT NULL,
        `published_year` INT DEFAULT NULL,
        `pdf_file`       VARCHAR(500) DEFAULT NULL,
        `pdf_url`        VARCHAR(1000) DEFAULT NULL,
        `cover_image`    VARCHAR(500) DEFAULT NULL,
        `description`    TEXT DEFAULT NULL,
        `views`          INT NOT NULL DEFAULT 0,
        `downloads`      INT NOT NULL DEFAULT 0,
        `status`         ENUM('active','inactive') NOT NULL DEFAULT 'active',
        `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        KEY `fk_category` (`category_id`),
        CONSTRAINT `fk_book_category`
            FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "Table `books` ready.";

    $stmt = $pdo->query("SHOW COLUMNS FROM `books` LIKE 'pdf_url'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE `books` ADD COLUMN `pdf_url` VARCHAR(1000) DEFAULT NULL AFTER `pdf_file`");
        $success[] = "Column `books.pdf_url` added.";
    }

    // Slides
    $pdo->exec("CREATE TABLE IF NOT EXISTS `slides` (
        `id`          INT AUTO_INCREMENT PRIMARY KEY,
        `title_en`    VARCHAR(255) DEFAULT NULL,
        `title_km`    VARCHAR(255) DEFAULT NULL,
        `subtitle_en` TEXT DEFAULT NULL,
        `subtitle_km` TEXT DEFAULT NULL,
        `image`       VARCHAR(500) DEFAULT NULL,
        `link`        VARCHAR(500) DEFAULT NULL,
        `sort_order`  INT NOT NULL DEFAULT 0,
        `status`      ENUM('active','inactive') NOT NULL DEFAULT 'active',
        `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "Table `slides` ready.";

    // Footer settings
    $pdo->exec("CREATE TABLE IF NOT EXISTS `footer_settings` (
        `id`          INT AUTO_INCREMENT PRIMARY KEY,
        `section_key` VARCHAR(100) NOT NULL,
        `content_en`  TEXT DEFAULT NULL,
        `content_km`  TEXT DEFAULT NULL,
        `updated_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY `uk_key` (`section_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $success[] = "Table `footer_settings` ready.";

    // Seed admin user
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'");
    if ($stmt->fetchColumn() == 0) {
        $hash = password_hash('Admin@123', PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO users (username,email,password,role) VALUES (?,?,?,'admin')")
            ->execute(['admin', 'admin@setec.edu.kh', $hash]);
        $success[] = "Admin user created: admin@setec.edu.kh / Admin@123";
    } else {
        $success[] = "Admin user already exists — skipped.";
    }

    // Seed categories
    $stmt = $pdo->query("SELECT COUNT(*) FROM categories");
    if ($stmt->fetchColumn() == 0) {
        $cats = [
            ['Technology','បច្ចេកវិទ្យា'], ['Science','វិទ្យាសាស្ត្រ'],
            ['Mathematics','គណិតវិទ្យា'], ['Literature','អក្សរសាស្ត្រ'],
            ['Business','ពាណិជ្ជកម្ម'],   ['Engineering','វិស្វកម្ម'],
            ['Medicine','វេជ្ជសាស្ត្រ'],   ['Law','ច្បាប់'],
        ];
        $stmt = $pdo->prepare("INSERT INTO categories (name_en,name_km) VALUES (?,?)");
        foreach ($cats as $c) $stmt->execute($c);
        $success[] = "Categories seeded.";
    }

    // Seed slides
    $stmt = $pdo->query("SELECT COUNT(*) FROM slides");
    if ($stmt->fetchColumn() == 0) {
        $slides = [
            ['Welcome to SETEC Library','សូមស្វាគមន៍មកកាន់បណ្ណាល័យ SETEC','Discover thousands of books and digital resources','រកឃើញសៀវភៅ និងធនធានឌីជីថលរាប់ពាន់',1],
            ['Excellent Tertiary Education','ការអប់រំកម្រិតខ្ពស់','Learn, Grow, and Succeed with SETEC','រៀន, លូតលាស់, ជោគជ័យជាមួយ SETEC',2],
            ['Free Digital Library','បណ្ណាល័យឌីជីថលឥតគិតថ្លៃ','Access PDF books anytime, anywhere','ចូលប្រើសៀវភៅ PDF គ្រប់ពេល គ្រប់ទីកន្លែង',3],
        ];
        $stmt = $pdo->prepare("INSERT INTO slides (title_en,title_km,subtitle_en,subtitle_km,sort_order) VALUES (?,?,?,?,?)");
        foreach ($slides as $s) $stmt->execute($s);
        $success[] = "Slides seeded.";
    }

    // Seed footer
    $stmt = $pdo->query("SELECT COUNT(*) FROM footer_settings");
    if ($stmt->fetchColumn() == 0) {
        $footer = [
            ['about','SETEC Library provides excellent tertiary education resources for students, researchers, and educators in Cambodia.','បណ្ណាល័យ SETEC ផ្តល់ធនធានការអប់រំកម្រិតខ្ពស់សម្រាប់និស្សិត អ្នកស្រាវជ្រាវ និងអ្នកអប់រំ។'],
            ['address','No. 10, Street 2004, Phnom Penh, Cambodia','លេខ ១០, ផ្លូវ ២០០៤, ភ្នំពេញ, កម្ពុជា'],
            ['phone','+855 23 000 000','+855 23 000 000'],
            ['email','library@setec.edu.kh','library@setec.edu.kh'],
            ['copyright','© 2024 SETEC Library. All rights reserved.','© ២០២៤ បណ្ណាល័យ SETEC។ រក្សាសិទ្ធិគ្រប់យ៉ាង។'],
        ];
        $stmt = $pdo->prepare("INSERT INTO footer_settings (section_key,content_en,content_km) VALUES (?,?,?)");
        foreach ($footer as $f) $stmt->execute($f);
        $success[] = "Footer settings seeded.";
    }

    // Seed sample books
    $stmt = $pdo->query("SELECT COUNT(*) FROM books");
    if ($stmt->fetchColumn() == 0) {
        $books = [
            ['Introduction to Computer Science','John Smith',1,2023,'A comprehensive introduction to CS concepts, algorithms, and programming.',245],
            ['Advanced Mathematics','Dr. Sarah Johnson',3,2022,'Covers calculus, linear algebra, and discrete mathematics.',189],
            ['Business Management Fundamentals','Prof. David Lee',5,2023,'Essential business management principles for modern organizations.',312],
            ['Engineering Mechanics','Dr. Robert Chen',6,2021,'Statics and dynamics for civil and mechanical engineering.',156],
            ['Physics for Scientists','Dr. Maria Garcia',2,2022,'Comprehensive physics covering classical and modern concepts.',203],
            ['Introduction to Law','Prof. James Wilson',8,2023,'Fundamentals of legal systems and principles.',98],
        ];
        $stmt = $pdo->prepare("INSERT INTO books (title,author,category_id,published_year,description,views) VALUES (?,?,?,?,?,?)");
        foreach ($books as $b) $stmt->execute($b);
        $success[] = "Sample books seeded.";
    }

    // Create upload directories
    foreach (['uploads','uploads/books','uploads/covers','uploads/slides'] as $dir) {
        $path = __DIR__ . '/' . $dir;
        if (!is_dir($path)) mkdir($path, 0755, true);
    }
    $success[] = "Upload directories created.";

} catch (PDOException $e) {
    $errors[] = $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>SETEC Library — Setup</title>
<style>
  body{font-family:sans-serif;max-width:600px;margin:60px auto;padding:0 20px}
  h1{color:#00A651}
  .ok{color:#00A651;margin:4px 0} .err{color:#d32f2f;margin:4px 0}
  .box{background:#f5f5f5;border-radius:8px;padding:20px;margin:20px 0}
  a{color:#00A651}
  .warn{background:#fff3e0;border-left:4px solid #ff9800;padding:12px 16px;border-radius:4px;margin-top:20px}
</style>
</head>
<body>
<h1>SETEC Library Setup</h1>
<?php if ($errors): ?>
  <div style="background:#ffebee;border-left:4px solid #d32f2f;padding:16px;border-radius:4px">
    <strong>Setup failed:</strong>
    <?php foreach($errors as $e): ?><p class="err">✗ <?=htmlspecialchars($e)?></p><?php endforeach; ?>
    <p>Please check your database credentials in setup.php</p>
  </div>
<?php else: ?>
  <div class="box">
    <?php foreach($success as $s): ?><p class="ok">✓ <?=htmlspecialchars($s)?></p><?php endforeach; ?>
  </div>
  <p><a href="index.php">→ Go to Library</a> &nbsp;|&nbsp; <a href="admin/">→ Go to Admin Panel</a></p>
  <div class="warn"><strong>⚠ Security:</strong> Delete or rename <code>setup.php</code> after setup!</div>
<?php endif; ?>
</body>
</html>
