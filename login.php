<?php include("connection.php"); session_start(); ?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>تسجيل الدخول</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="text-center">تسجيل الدخول</h2>
  <form method="POST" class="p-4 bg-white shadow rounded">
    <input type="email" name="email" class="form-control mb-3" placeholder="الايميل" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="كلمة المرور" required>
    <button type="submit" name="login" class="btn btn-success w-100">دخول</button>
  </form>
</div>

<?php
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            header("Location: dashboard.php");
        } else {
            echo "<script>alert('كلمة المرور خاطئة');</script>";
        }
    } else {
        echo "<script>alert('الايميل غير موجود');</script>";
    }
}
?>
</body>
</html>
