<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_name = $_POST['name'];

    if (empty($category_name)) {
        echo "<div class='alert alert-danger'> اسم الفئة مطلوب!</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $category_name);
        if ($stmt->execute()) {
            echo "<div class='alert alert-success'> تم إضافة الفئة بنجاح!</div>";
        } else {
            echo "<div class='alert alert-danger'> فشل في إضافة الفئة.</div>";
        }
    }
}
?>

<h3>إضافة فئة جديدة</h3>
<form method="POST">
    <div class="mb-3">
        <label>اسم الفئة:</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <input type="submit" value="إضافة" class="btn btn-primary">
</form>

<?php include 'footer.php'; ?>
