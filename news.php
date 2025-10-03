<?php include("connection.php"); session_start(); if(!isset($_SESSION['user_id'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>الأخبار</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h3>جميع الأخبار</h3>
  <table class="table table-bordered table-striped">
    <tr>
      <th>العنوان</th>
      <th>الفئة</th>
      <th>الصورة</th>
      <th>الإجراءات</th>
    </tr>
    <?php
    $sql = "SELECT news.*, categories.name as cat FROM news 
            LEFT JOIN categories ON news.category_id=categories.id 
            WHERE deleted=0";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
          <td>{$row['title']}</td>
          <td>{$row['cat']}</td>
          <td><img src='{$row['image']}' width='100'></td>
          <td>
            <a href='edit_news.php?id={$row['id']}' class='btn btn-warning btn-sm'>تعديل</a>
            <a href='news.php?delete={$row['id']}' class='btn btn-danger btn-sm'>حذف</a>
          </td>
        </tr>";
    }

    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $conn->query("UPDATE news SET deleted=1 WHERE id=$id");
        echo "<script>alert('تم الحذف');window.location='news.php';</script>";
    }
    ?>
  </table>
</div>

</body>
</html>
