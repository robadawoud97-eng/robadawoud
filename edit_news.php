<?php
include("connection.php"); 
session_start(); 
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id == 0){
    echo "خطأ: لا يوجد خبر محدد";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$news = $stmt->get_result()->fetch_assoc();

if(!$news){
    echo "هذا الخبر غير موجود";
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>تعديل خبر</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h3>تعديل الخبر</h3>
  <form method="POST" enctype="multipart/form-data" class="p-4 bg-white shadow rounded">
    <input type="text" name="title" class="form-control mb-3" value="<?php echo $news['title']; ?>" required>

    <textarea name="details" class="form-control mb-3"><?php echo $news['details']; ?></textarea>

    <input type="file" name="image" class="form-control mb-3">
    <?php if ($news['image']) echo "<img src='{$news['image']}' width='120'>"; ?>

    <button type="submit" name="update" class="btn btn-primary">تحديث</button>
  </form>
</div>

<?php
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $details = $_POST['details'];
    $img = $news['image'];

    if (!empty($_FILES['image']['name'])) {
        $img = "uploads/" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $img);
    }

    $sql = "UPDATE news SET title='$title', details='$details', image='$img' WHERE id=$id";
    if ($conn->query($sql)) {
        echo "<script>alert('تم التحديث');window.location='news.php';</script>";
    }
}
?>
</body>
</html>
