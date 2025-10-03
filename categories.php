<?php include("connection.php");
 session_start();
  if(!isset($_SESSION['user_id'])) 
  header("Location: login.php");


?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>عرض الفئات</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h3>جميع الفئات</h3>
  <table class="table table-bordered table-striped">
    <tr>
      <th>رقم</th>
      <th>اسم الفئة</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM categories");
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td></tr>";
    }
    ?>
  </table>
</div>

</body>
</html>
