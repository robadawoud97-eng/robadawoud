<?php include("connection.php"); session_start(); if(!isset($_SESSION['user_id'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>إضافة فئة</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h3>إضافة فئة جديدة</h3>
  <form method="POST" class="p-4 bg-white shadow rounded">
    <input type="text" name="name" class="form-control mb-3" placeholder="اسم الفئة" required>
    <button type="submit" name="save" class="btn btn-primary">حفظ</button>
  </form>
</div>

<?php
if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $sql = "INSERT INTO categories (name) VALUES ('$name')";
    if ($conn->query($sql)) {
        echo "<script>alert('تمت الإضافة بنجاح');window.location='categories.php';</script>";
    }
}
?>
</body>
</html>
