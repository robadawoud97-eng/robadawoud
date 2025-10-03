<?php 
include("connection.php"); ?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>تسجيل جديد</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="text-center">إنشاء حساب</h2>
  <form method="POST" class="p-4 bg-white shadow rounded">
    <input type="text" name="name" class="form-control mb-3" placeholder="الاسم" required>
    <input type="email" name="email" class="form-control mb-3" placeholder="الايميل" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="كلمة المرور" required>
    <button type="submit" name="register" class="btn btn-primary w-100">تسجيل</button>
  </form>
</div>

<?php
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$pass')";
    if ($conn->query($sql)) {
        echo "<script>alert('تم التسجيل بنجاح');window.location='login.php';</script>";
    } else {
        echo "خطأ: " . $conn->error;
    }
}
?>
</body>
</html>
