<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نظام الأخبار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php"> نظام الأخبار</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="add_category.php">إضافة فئة</a></li>
        <li class="nav-item"><a class="nav-link" href="view_categories.php">عرض الفئات</a></li>
        <li class="nav-item"><a class="nav-link" href="add_news.php">إضافة خبر</a></li>
        <li class="nav-item"><a class="nav-link" href="view_news.php">عرض الأخبار</a></li>
        <li class="nav-item"><a class="nav-link" href="deleted_news.php">المحذوفات</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="logout.php">تسجيل الخروج</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container">
