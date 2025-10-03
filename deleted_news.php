<?php include("connection.php"); session_start(); if(!isset($_SESSION['user_id'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>الأخبار المحذوفة</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h3>الأخبار المحذوفة</h3>
  <table class="table table-bordered table-striped">
    <tr>
      <th>العنوان</th>
      <th>الفئة</th>
      <th>تفاصيل</th>
    </tr>
    <?php
    $sql = "SELECT news.*, categories.name as cat FROM news 
            LEFT JOIN categories ON news.category_id=categories.id 
            WHERE deleted=1";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
          <td>{$row['title']}</td>
          <td>{$row['cat']}</td>
          <td>{$row['details']}</td>
        </tr>";
    }
    ?>
  </table>
</div>

</body>
</html>
