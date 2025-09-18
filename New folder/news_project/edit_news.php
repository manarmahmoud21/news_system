<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
include 'header.php';

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'> رقم الخبر غير موجود.</div>";
    include 'footer.php';
    exit();
}

$news_id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
$stmt->bind_param("i", $news_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='alert alert-danger'> لم يتم العثور على الخبر.</div>";
    include 'footer.php';
    exit();
}

$news = $result->fetch_assoc();
$categories = $conn->query("SELECT id, name FROM categories");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $details = $_POST['details'];
    $newImage = $news['image'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $newImage = time() . "_" . basename($_FILES["image"]["name"]);
        $targetPath = "uploads/" . $newImage;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetPath);
    }

    $update = $conn->prepare("UPDATE news SET title = ?, category_id = ?, details = ?, image = ? WHERE id = ?");
    $update->bind_param("sissi", $title, $category, $details, $newImage, $news_id);

    if ($update->execute()) {
        echo "<div class='alert alert-success'> تم تحديث الخبر بنجاح.</div>";
        echo "<a href='view_news.php' class='btn btn-primary'> العودة</a>";
        include 'footer.php';
        exit();
    } else {
        echo "<div class='alert alert-danger'> حدث خطأ أثناء التحديث.</div>";
    }
}
?>

<h3> تعديل الخبر</h3>

<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label>العنوان:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($news['title']); ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>الفئة:</label>
        <select name="category" class="form-select" required>
            <?php while($cat = $categories->fetch_assoc()): ?>
                <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $news['category_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($cat['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label>التفاصيل:</label>
        <textarea name="details" class="form-control" rows="5" required><?php echo htmlspecialchars($news['details']); ?></textarea>
    </div>
    <div class="mb-3">
        <label>الصورة الحالية:</label><br>
        <?php if (!empty($news['image'])): ?>
            <img src="uploads/<?php echo $news['image']; ?>" width="100"><br>
        <?php else: ?>
            لا توجد صورة<br>
        <?php endif; ?>
    </div>
    <div class="mb-3">
        <label>تغيير الصورة:</label>
        <input type="file" name="image" class="form-control">
    </div>
    <input type="submit" value="حفظ التعديلات" class="btn btn-success">
</form>

<?php include 'footer.php'; ?>
