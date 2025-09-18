<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if (!isset($_GET['id'])) {
    echo " رقم الخبر غير موجود.";
    exit();
}

$news_id = $_GET['id'];

// تحديث حالة الخبر إلى محذوف
$stmt = $conn->prepare("UPDATE news SET is_deleted = 1 WHERE id = ?");
$stmt->bind_param("i", $news_id);

if ($stmt->execute()) {
    echo "<p style='color:green;'> تم حذف الخبر بنجاح.</p>";
} else {
    echo "<p style='color:red;'> فشل في حذف الخبر.</p>";
}

echo "<a href='view_news.php'> الرجوع لقائمة الأخبار</a>";
?>
