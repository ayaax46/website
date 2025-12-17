<?php
session_start();
require 'config.php';

// تعيين اللغة
$lang = 'en';
if(isset($_GET['lang']) && ($_GET['lang']=='ar')) $lang='ar';

// جلب السيرفرات
$sql = "SELECT * FROM servers";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="UTF-8">
<title><?= $lang=='ar'?'استضافة MTA':'MTA Host' ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
  <h1><?= $lang=='ar'?'استضافة MTA':'MTA Host' ?></h1>
  <nav>
    <a href="index.php?lang=<?= $lang ?>"><?= $lang=='ar'?'الرئيسية':'Home' ?></a>
    <a href="user/dashboard.php?lang=<?= $lang ?>"><?= $lang=='ar'?'لوحة التحكم':'Dashboard' ?></a>
    <a href="user/login.php?lang=<?= $lang ?>"><?= $lang=='ar'?'تسجيل الدخول':'Login' ?></a>
  </nav>
</header>

<section class="servers-list">
<?php while($row = $result->fetch_assoc()): ?>
  <div class="server-card">
    <img src="assets/images/<?= $row['logo'] ?>" alt="Logo">
    <h2><?= $row['name'] ?></h2>
    <p><?= $lang=='ar'?'اللاعبين:':'Players:' ?> <?= $row['players_now'] ?>/<?= $row['players_max'] ?></p>
    <a href="server.php?id=<?= $row['id'] ?>&lang=<?= $lang ?>"><?= $lang=='ar'?'عرض':'View' ?></a>
  </div>
<?php endwhile; ?>
</section>

<script src="assets/js/main.js"></script>
</body>
</html>
