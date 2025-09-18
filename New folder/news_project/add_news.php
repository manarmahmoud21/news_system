<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
include 'header.php';

// جلب الفئات
$categories = $conn->query("SELECT id, name FROM categories");

// عند الإرسال
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $details = $_POST['details'];
    $user_id = $_SESSION['user_id'];
    $imageName = '';

    // رفع الصورة
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetPath = "uploads/" . $imageName;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetPath);
    }

    // إدخال الخبر
    $stmt = $conn->prepare("INSERT INTO news (title, category_id, details, image, user_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sissi", $title, $category, $details, $imageName, $user_id);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'> تم إضافة الخبر بنجاح!</div>";
    } else {
        echo "<div class='alert alert-danger'> حدث خطأ أثناء إضافة الخبر.</div>";
    }
}
?>

<div class="card shadow p-4 mb-5 bg-white rounded">
    <h3 class="mb-4"> إضافة خبر جديد</h3>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">العنوان:</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">الفئة:</label>
            <select name="category" class="form-select" required>
                <option value="">-- اختر فئة --</option>
                <?php while($cat = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $cat['id']; ?>">
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">التفاصيل:</label>
            <textarea name="details" class="form-control" rows="5" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">الصورة:</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">إضافة الخبر</button>
        <a href="dashboard.php" class="btn btn-secondary ms-2"> الرجوع للوحة التحكم</a>
    </form>
</div>

<?php include 'footer.php'; ?>
