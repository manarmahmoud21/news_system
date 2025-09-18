<?php
include 'db.php';
include 'header.php';

// جلب آخر 6 أخبار مضافة (وغير محذوفة)
$query = "
SELECT news.title, news.details, news.image, categories.name AS category_name
FROM news
JOIN categories ON news.category_id = categories.id
WHERE news.is_deleted = 0
ORDER BY news.id DESC
LIMIT 6
";

$result = $conn->query($query);
?>

<div class="text-center mb-5">
    <h1 class="display-4"> مرحبًا بك في نظام إدارة الأخبار</h1>
    <p class="lead">تابع أحدث الأخبار السياسية، الرياضية، التقنية، والمزيد...</p>
    <a href="login.php" class="btn btn-primary btn-lg">تسجيل الدخول</a>
    <a href="register.php" class="btn btn-outline-secondary btn-lg">إنشاء حساب</a>
</div>

<hr>

<h3 class="mb-4"> أحدث الأخبار</h3>

<div class="row">
<?php while ($row = $result->fetch_assoc()): ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <?php if (!empty($row['image'])): ?>
                <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
            <?php else: ?>
                <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top">
            <?php endif; ?>
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                <p class="card-text">
                    <span class="badge bg-info"><?php echo htmlspecialchars($row['category_name']); ?></span><br>
                    <?php echo mb_substr(htmlspecialchars($row['details']), 0, 100) . '...'; ?>
                </p>
            </div>
        </div>
    </div>
<?php endwhile; ?>
</div>

<?php include 'footer.php'; ?>
