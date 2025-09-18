<?php
session_start();

// حذف جميع بيانات الجلسة
session_unset();

// إنهاء الجلسة بالكامل
session_destroy();

// إعادة التوجيه لصفحة تسجيل الدخول أو الرئيسية
header("Location: login.php");
exit();
