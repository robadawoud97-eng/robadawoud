<?php include("connection.php"); session_start(); if(!isset($_SESSION['user_id'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>إضافة خبر</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h3>إضافة خبر جديد</h3>
  <form method="POST" enctype="multipart/form-data" class="p-4 bg-white shadow rounded">
    <input type="text" name="title" class="form-control mb-3" placeholder="عنوان الخبر" required>

    <select name="category_id" class="form-control mb-3" required>
      <option value="">اختر الفئة</option>
      <?php
      $cats = $conn->query("SELECT * FROM categories");
      while ($c = $cats->fetch_assoc()) {
          echo "<option value='{$c['id']}'>{$c['name']}</option>";
      }
      ?>
    </select>

    <textarea name="details" class="form-control mb-3" placeholder="تفاصيل الخبر"></textarea>
    <input type="file" name="image" class="form-control mb-3">

    <button type="submit" name="save" class="btn btn-primary">حفظ الخبر</button>
  </form>
</div>

<?php
if (isset($_POST['save'])) {
    $title = $_POST['title'];
    $cat = $_POST['category_id'];
    $details = $_POST['details'];
    $user_id = $_SESSION['user_id'];

    $img = "";
    if (!empty($_FILES['image']['name'])) {
        $img = "uploads/" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $img);
    }

    $sql = "INSERT INTO news (title, category_id, details, image, user_id) VALUES ('$title', '$cat', '$details', '$img', '$user_id')";
    if ($conn->query($sql)) {
        echo "<script>alert('تمت إضافة الخبر');window.location='news.php';</script>";
    }
}
?>
</body>
</html>
