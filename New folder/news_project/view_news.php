<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
include 'header.php';

$query = "
SELECT news.id, news.title, news.details, news.image, categories.name AS category_name, users.name AS user_name
FROM news
JOIN categories ON news.category_id = categories.id
JOIN users ON news.user_id = users.id
WHERE news.is_deleted = 0
ORDER BY news.id DESC
";

$result = $conn->query($query);
?>

<h3> جميع الأخبار</h3>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>العنوان</th>
            <th>الفئة</th>
            <th>التفاصيل</th>
            <th>الصورة</th>
            <th>أضيف بواسطة</th>
            <th>خيارات</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['category_name']); ?></td>
            <td><?php echo htmlspecialchars($row['details']); ?></td>
            <td>
                <?php if ($row['image']): ?>
                    <img src="uploads/<?php echo $row['image']; ?>" width="80">
                <?php else: ?>
                    لا صورة
                <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($row['user_name']); ?></td>
            <td>
                <a href="edit_news.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">تعديل</a>
                <a href="delete_news.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل تريد حذف الخبر؟')">حذف</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
