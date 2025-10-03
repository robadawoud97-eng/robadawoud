<?php session_start(); if(!isset($_SESSION['user_id'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>لوحة التحكم</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand">نظام الأخبار</a>
    <div>
      <a href="add_category.php" class="btn btn-outline-light">إضافة فئة</a>
      <a href="categories.php" class="btn btn-outline-light">عرض الفئات</a>
      <a href="add_news.php" class="btn btn-outline-light">إضافة خبر</a>
      <a href="news.php" class="btn btn-outline-light">عرض الأخبار</a>
      <a href="deleted_news.php" class="btn btn-outline-light">الأخبار المحذوفة</a>
      <a href="logout.php" class="btn btn-danger">خروج</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h3>مرحبا <?php echo $_SESSION['name']; ?> 👋</h3>
  <p>يمكنك إدارة الأخبار من القائمة أعلاه</p>
</div>

</body>
</html>
